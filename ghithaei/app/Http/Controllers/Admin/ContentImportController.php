<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class ContentImportController extends Controller
{
    /**
     * Display the content import page.
     */
    public function index()
    {
        return view('admin-views.pages.content-import.index');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'type' => 'required|in:food_categories,foods,articles,tips,alerts',
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $type = $request->input('type');
        $file = $request->file('file');

        // Parse file (Currently relying on fgetcsv, assuming the file is CSV or user installs an Excel package)
        $rows = $this->parseFile($file);

        if (empty($rows) || count($rows) < 2) {
            return back()->withErrors(['file' => 'The uploaded file is empty or missing data rows.']);
        }

        $header = array_shift($rows);
        $header = array_map(function($h) { return trim(strtolower($h)); }, $header);

        $requiredColumns = $this->getRequiredColumns($type);
        $missingHeaders = array_diff($requiredColumns, $header);

        if (!empty($missingHeaders)) {
            return back()->withErrors(['file' => 'Missing required columns: ' . implode(', ', $missingHeaders)]);
        }

        $validRows = [];
        $now = now();

        foreach ($rows as $index => $row) {
            // Skip completely empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            // Ensure the row has the same number of elements as the header
            $row = array_pad($row, count($header), null);
            $rowData = array_combine($header, $row);

            // Validate required fields
            $isValid = true;
            foreach ($requiredColumns as $reqCol) {
                if (empty(trim(isset($rowData[$reqCol]) ? $rowData[$reqCol] : ''))) {
                    $isValid = false;
                    break;
                }
            }

            if ($isValid) {
                $preparedData = $this->prepareDataForDb($type, $rowData);
                $preparedData['created_at'] = $now;
                $preparedData['updated_at'] = $now;
                $validRows[] = $preparedData;
            }
        }

        if (empty($validRows)) {
            return back()->withErrors(['file' => 'No valid rows found. Please check required fields.']);
        }

        try {
            \Illuminate\Support\Facades\DB::table($type)->insert($validRows);
        } catch (\Exception $e) {
            return back()->withErrors(['file' => 'Error importing data: ' . $e->getMessage()]);
        }

        return back()->with('success', \App\Helpers\MenuHelper::isActive('en') ? 'Content imported successfully. (' . count($validRows) . ' rows)' : 'تم استيراد المحتوى بنجاح. (' . count($validRows) . ' صف)');
    }


    protected function parseFile($file)
    {
        $extension = $file->getClientOriginalExtension();
        $rows = [];

        if (in_array(strtolower($extension), ['csv', 'txt', 'xlsx', 'xls'])) {
            try {
                // OpenSpout/FastExcel requires the actual file extension to exist on disk to guess the format (.tmp fails).
                // Thus we securely store it with its true extension temporarily.
                $fileName = 'import_' . uniqid() . '.' . $extension;
                $file->move(storage_path('app/temp'), $fileName);
                $absolutePath = storage_path('app/temp/' . $fileName);

                // OpenSpout internal extraction needs a writable system temp directory when unzipping .xlsx files.
                $tempPath = storage_path('app/temp');
                if (!is_dir($tempPath)) {
                    mkdir($tempPath, 0777, true);
                }

                // Force PHP to resolve sys_get_temp_dir() to our Laravel writable directory
                ini_set('sys_temp_dir', $tempPath);
                putenv('TMP=' . $tempPath);
                putenv('TEMP=' . $tempPath);
                putenv('TMPDIR=' . $tempPath);

                // Read the file using FastExcel
                $collection = (new FastExcel)->configureOptionsUsing(function ($options) use ($tempPath) {
                    if (method_exists($options, 'setTempFolder')) {
                        $options->setTempFolder($tempPath);
                    }
                })->import($absolutePath);

                if ($collection->isNotEmpty()) {
                    // FastExcel parses into an associative array, we convert it back to a raw numeric matrix
                    // where row [0] is the headers to maintain compatibility with our validation logic.
                    $rows[] = array_keys($collection->first());
                    foreach ($collection as $row) {
                        $rows[] = array_values($row);
                    }
                }

                // Delete the temporary file
                if (file_exists($absolutePath)) {
                    unlink($absolutePath);
                }
            }
            catch (\Exception $e) {
                // Keep a fallback if the package fails
                if (in_array(strtolower($extension), ['csv', 'txt'])) {
                    if (($handle = fopen($file->getRealPath(), "r")) !== FALSE) {
                        while (($data = fgetcsv($handle, 10000, ",")) !== FALSE) {
                            $rows[] = $data;
                        }
                        fclose($handle);
                    }
                } else {
                    throw new \Exception('Failed to process .xlsx file natively. ' . $e->getMessage());
                }
            }
        } else {
            throw new \Exception('Unsupported file format.');
        }

        return $rows;
    }

    /**
     * Define the complete template columns for each type.
     */
    protected function getTemplateColumns($type)
    {
        $columns = [
            'food_categories' => ['name', 'description'],
            'foods' => [
                'name', 'category_id', 'description', 'glycemic_index', 'sodium_level',
                'is_allowed_diabetes', 'is_allowed_pressure', 'health_score', 'recommended_for',
                'sugar_impact', 'pressure_impact', 'image',
            ],
            'tips' => [
                'title', 'content', 'disease_type', 'min_age', 'max_age', 'min_sugar',
                'max_sugar', 'min_pressure_systolic', 'max_pressure_systolic',
                'min_pressure_diastolic', 'max_pressure_diastolic', 'image'
            ],
            'articles' => ['title', 'content', 'image', 'target_disease', 'target_age_group','difficulty_level', 'tags'],



            'alerts' => ['title', 'message', 'alert_type', 'min_value', 'max_value'],
        ];

        return isset($columns[$type]) ? $columns[$type] : [];
    }

    /**
     * Define the REQUIRED columns for each type.
     */
    protected function getRequiredColumns($type)
    {
        $required = [
            'food_categories' => ['name'],
            'foods' => ['name', 'category_id', 'is_allowed_diabetes', 'is_allowed_pressure'],
            'articles' => ['title', 'content'],
            'tips' => ['title', 'content'],
            'alerts' => ['title', 'message', 'alert_type'],
        ];

        return isset($required[$type]) ? $required[$type] : [];
    }

    /**
     * Map the row data to the actual DB columns/types.
     */
    protected function prepareDataForDb($type, $rowData)
    {
        $insertData = [];
        $columns = $this->getTemplateColumns($type);

        foreach ($columns as $col) {
            $val = isset($rowData[$col]) ? trim($rowData[$col]) : null;

            // Type casting and formatting
            if ($val === '') {
                $val = null;
            }

            // Special transformations
            if ($type === 'foods' && in_array($col, ['is_allowed_diabetes', 'is_allowed_pressure'])) {
                $val = ($val === '1' || strtolower($val) === 'yes' || strtolower($val) === 'true') ? 1 : 0;
            }

            $insertData[$col] = $val;
        }

        return $insertData;
    }

    /**
     * Download an empty template for a specific content type.
     */
    public function downloadTemplate($type)
    {
        if (!in_array($type, ['food_categories', 'foods', 'articles', 'tips', 'alerts'])) {
            abort(404);
        }

        $filePath = storage_path("app/public/templates/{$type}_import_template.xlsx");

        if (!file_exists($filePath)) {
            abort(404, 'Template not found.');
        }

        return response()->download($filePath);
    }
}

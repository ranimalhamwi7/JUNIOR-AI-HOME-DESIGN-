<?php

namespace App\Console\Commands;



use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ImportSyriaCompanies extends Command
{
    protected $signature = 'app:import-syria-companies';

    protected $description = 'Import Syrian companies and their products from CSV files';

    public function handle()
    {
        $companiesPath = storage_path('app/imports/companies.csv');
        $productsPath = storage_path('app/imports/products_catalog.csv');

        if (!file_exists($companiesPath) || !file_exists($productsPath)) {
            $this->error('CSV files were not found in storage/app/imports.');
            return self::FAILURE;
        }

        try {
            $companies = $this->readCsv($companiesPath);
            $products = $this->readCsv($productsPath);

            if (empty($companies) || empty($products)) {
                $this->error('One or both CSV files are empty or invalid.');
                return self::FAILURE;
            }

            $companyColumns = Schema::getColumnListing('companies');
            $userColumns = Schema::getColumnListing('users');
            $productColumns = Schema::getColumnListing('products');

            $companyCreated = 0;
            $companyReused = 0;
            $usersCreated = 0;
            $productsCreated = 0;
            $productsUpdated = 0;
            $productsSkipped = 0;

            $companyIds = [];

            DB::transaction(function () use (
                $companies,
                $products,
                $companyColumns,
                $userColumns,
                $productColumns,
                &$companyCreated,
                &$companyReused,
                &$usersCreated,
                &$productsCreated,
                &$productsUpdated,
                &$productsSkipped,
                &$companyIds
            ) {
                $existingCompanies = DB::table('companies')->get();

                // Import companies
                foreach ($companies as $row) {
                    $code = trim($row['معرّف'] ?? '');
                    $name = trim($row['اسم الشركة/المتجر'] ?? '');

                    if ($name === '') {
                        continue;
                    }

                    $normalizedName = $this->normalize($name);

                    $existing = $existingCompanies->first(function ($company) use ($normalizedName) {
                        return $this->normalize($company->company_name) === $normalizedName;
                    });

                    $userId = $existing->user_id ?? null;

                    // Create a demo company account if needed
                    if (!$userId) {
                        $emailCode = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $code));

                        if ($emailCode === '') {
                            $emailCode = substr(md5($name), 0, 10);
                        }

                        $email = 'syria.' . $emailCode . '@example.com';

                        $user = DB::table('users')->where('email', $email)->first();

                        if ($user) {
                            $userId = $user->user_id;
                        } else {
                            $userData = [
                                'name' => $name,
                                'email' => $email,
                                'password' => Hash::make('SyriaDemo@12345'),
                                'role' => 'company',
                              
                            ];

                            $userData = array_intersect_key($userData, array_flip($userColumns));

                            if (in_array('created_at', $userColumns)) {
                                $userData['created_at'] = now();
                            }

                            if (in_array('updated_at', $userColumns)) {
                                $userData['updated_at'] = now();
                            }

                            $userId = DB::table('users')->insertGetId($userData, 'user_id');
                            $usersCreated++;
                        }
                    }

                    if ($existing) {
                        $companyId = $existing->company_id;
                        $companyReused++;

                        $updateData = [];

                        if (in_array('user_id', $companyColumns) && empty($existing->user_id)) {
                            $updateData['user_id'] = $userId;
                        }

                        if (in_array('updated_at', $companyColumns)) {
                            $updateData['updated_at'] = now();
                        }

                        if (!empty($updateData)) {
                            DB::table('companies')
                                ->where('company_id', $companyId)
                                ->update($updateData);
                        }
                    } else {
                        $description = trim(
                            ($row['الفئة الرئيسية'] ?? '') . ' - ' .
                            ($row['التخصصات'] ?? '') . ' - ' .
                            ($row['المحافظة'] ?? '') . ' - ' .
                            ($row['العنوان/المنطقة'] ?? '')
                        );

                        $companyData = [
                            'company_name' => $name,
                            'description' => $description,
                            'rating' => 0,
                            'portfolio_images' => null,
                            'user_id' => $userId,
                        ];

                        $companyData = array_intersect_key($companyData, array_flip($companyColumns));

                        if (in_array('created_at', $companyColumns)) {
                            $companyData['created_at'] = now();
                        }

                        if (in_array('updated_at', $companyColumns)) {
                            $companyData['updated_at'] = now();
                        }

                        $companyId = DB::table('companies')->insertGetId($companyData, 'company_id');
                        $companyCreated++;
                    }

                    $companyIds[$normalizedName] = $companyId;
                }

                // Import only products assigned to a known company
                foreach ($products as $row) {
                    $productCode = trim($row['معرّف المنتج'] ?? '');
                    $supplier = trim($row['الشركة/المورد'] ?? '');

                    if (
                        $productCode === '' ||
                        $supplier === '' ||
                        $this->normalize($supplier) === $this->normalize('غير منسوب لشركة محددة')
                    ) {
                        $productsSkipped++;
                        continue;
                    }

                    $supplierKey = $this->normalize($supplier);

                    if (!isset($companyIds[$supplierKey])) {
                        $productsSkipped++;
                        $this->warn("Company not matched for product {$productCode}: {$supplier}");
                        continue;
                    }

                    $companyId = $companyIds[$supplierKey];

                    $priceText = trim($row['السعر بالدولار USD'] ?? '');
                    $price = is_numeric($priceText) ? (float) $priceText : null;

                    $descriptionParts = array_filter([
                        trim($row['المواصفات/الحجم'] ?? ''),
                        trim($row['الوحدة'] ?? ''),
                        trim($row['نوع السعر'] ?? ''),
                        trim($row['ملاحظات'] ?? ''),
                    ]);

                    $productData = [
                        'name' => trim($row['اسم المنتج/المادة'] ?? ''),
                        'price' => $price,
                        'description' => implode(' | ', $descriptionParts),
                        'company_id' => $companyId,
                        'product_code' => $productCode,
                        'category' => trim($row['الفئة'] ?? ''),
                        'image_url' => trim($row['رابط صورة المنتج'] ?? '') ?: null,
                        'product_url' => trim($row['رابط المصدر'] ?? '') ?: null,
                        'country' => 'Syria',
                        'currency' => $price !== null ? 'USD' : null,
                        'source' => 'Syria Companies Catalog',
                    ];

                    $productData = array_intersect_key($productData, array_flip($productColumns));

                    if (in_array('updated_at', $productColumns)) {
                        $productData['updated_at'] = now();
                    }

                    $existingProduct = DB::table('products')
                        ->where('company_id', $companyId)
                        ->where('product_code', $productCode)
                        ->first();

                    if ($existingProduct) {
                        DB::table('products')
                            ->where('product_id', $existingProduct->product_id)
                            ->update($productData);

                        $productsUpdated++;
                    } else {
                        if (in_array('created_at', $productColumns)) {
                            $productData['created_at'] = now();
                        }

                        DB::table('products')->insert($productData);
                        $productsCreated++;
                    }
                }
            });

            $this->newLine();
            $this->info('Syria companies import completed successfully!');
            $this->line("New companies: {$companyCreated}");
            $this->line("Existing companies reused: {$companyReused}");
            $this->line("New demo accounts: {$usersCreated}");
            $this->line("New products imported: {$productsCreated}");
            $this->line("Existing products updated: {$productsUpdated}");
            $this->line("Products skipped: {$productsSkipped}");
            $this->newLine();
            $this->comment('Demo account password for newly created company accounts: SyriaDemo@12345');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Import failed: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');

        if (!$handle) {
            throw new \RuntimeException("Could not open CSV file: {$path}");
        }

        $headers = fgetcsv($handle, 0, ',', '"', '\\');

        if (!$headers) {
            fclose($handle);
            return [];
        }

        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
        $headers = array_map(fn ($header) => trim($header), $headers);

        $rows = [];

        while (($values = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
            if (count($values) !== count($headers)) {
                continue;
            }

            $row = array_combine($headers, $values);

            if ($row !== false) {
                $rows[] = $row;
            }
        }

        fclose($handle);

        return $rows;
    }

    private function normalize(string $value): string
    {
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = mb_strtolower(trim($value), 'UTF-8');
        $value = preg_replace('/\s+/u', ' ', $value);

        return trim($value);
    }
}
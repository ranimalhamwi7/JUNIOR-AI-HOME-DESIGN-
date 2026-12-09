<?php

namespace App\Console\Commands;



use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportIkeaProducts extends Command
{
    protected $signature = 'ikea:import';

    protected $description = 'Import IKEA USD products from CSV';

    public function handle()
    {
        $filePath = storage_path(
            'app/imports/ikea_products_usd_only.csv'
        );

        // Check CSV file
        if (!file_exists($filePath)) {
            $this->error('CSV file not found.');
            return self::FAILURE;
        }

        // Find IKEA company dynamically
        $company = DB::table('companies')
            ->where('company_name', 'IKEA')
            ->first();

        if (!$company) {
            $this->error('IKEA company not found.');
            return self::FAILURE;
        }

        // Get the correct company ID
        $companyId = $company->company_id;

        $handle = fopen($filePath, 'r');

        if (!$handle) {
            $this->error('Unable to open CSV file.');
            return self::FAILURE;
        }

        // Read CSV headers
        $headers = fgetcsv($handle, 0, ',', '"', '');

        if (!$headers) {
            fclose($handle);
            $this->error('CSV file is empty.');
            return self::FAILURE;
        }

        // Clean headers and remove UTF-8 BOM if present
        $headers = array_map('trim', $headers);

        $headers[0] = preg_replace(
            '/^\xEF\xBB\xBF/',
            '',
            $headers[0]
        );

        $imported = 0;
        $updated = 0;
        $skipped = 0;

        DB::beginTransaction();

        try {

            while (
                ($row = fgetcsv($handle, 0, ',', '"', '')) !== false
            ) {

                if (count($headers) !== count($row)) {
                    $skipped++;
                    continue;
                }

                $data = array_combine($headers, $row);

                // Import USD products only
                if (
                    strtoupper(trim($data['currency'] ?? ''))
                    !== 'USD'
                ) {
                    $skipped++;
                    continue;
                }

                $productCode = trim($data['item_no'] ?? '');

                $name = trim($data['name'] ?? '');

                if ($productCode === '' || $name === '') {
                    $skipped++;
                    continue;
                }

                // Prepare product description
                $description = trim(
                    ($data['type_name'] ?? '') . ' ' .
                    ($data['design'] ?? '')
                );

                // Get additional images without the main image
                $mainImage = trim($data['image_url'] ?? '');

                $allImages = array_filter(
                    explode('|', $data['image_urls'] ?? '')
                );

                $additionalImages = array_values(
                    array_filter(
                        $allImages,
                        function ($image) use ($mainImage) {
                            return trim($image) !== $mainImage;
                        }
                    )
                );

                $productData = [
                    'name' => $name,

                    'price' => is_numeric($data['price'] ?? null)
                        ? (float) $data['price']
                        : null,

                    'description' => $description,

                    'category' => $data['category'] ?? null,

                    'image_url' => $mainImage ?: null,

                    'additional_images' => json_encode(
                        $additionalImages,
                        JSON_UNESCAPED_SLASHES |
                        JSON_UNESCAPED_UNICODE
                    ),

                    'product_url' => $data['product_url'] ?? null,

                    'dimensions' => $data['measure'] ?? null,

                    'color' => $data['option_colour'] ?? null,

                    'country' => $data['country_name'] ?? null,

                    'currency' => 'USD',

                    'source' => 'IKEA',

                    'updated_at' => now(),
                ];

                // Check whether the product already exists
                $existingProduct = DB::table('products')
                    ->where('company_id', $companyId)
                    ->where('product_code', $productCode)
                    ->first();

                if ($existingProduct) {

                    // Update existing product
                    DB::table('products')
                        ->where('product_id', $existingProduct->product_id)
                        ->update($productData);

                    $updated++;

                } else {

                    // Insert new product
                    DB::table('products')->insert(
                        array_merge($productData, [
                            'company_id' => $companyId,
                            'product_code' => $productCode,
                            'created_at' => now(),
                        ])
                    );

                    $imported++;
                }
            }

            DB::commit();

            fclose($handle);

            $this->info('IKEA import completed successfully!');

            $this->info("New products imported: {$imported}");

            $this->info("Existing products updated: {$updated}");

            $this->info("Skipped rows: {$skipped}");

            return self::SUCCESS;

        } catch (\Throwable $e) {

            DB::rollBack();

            fclose($handle);

            $this->error(
                'Import failed: ' . $e->getMessage()
            );

            return self::FAILURE;
        }
    }
}
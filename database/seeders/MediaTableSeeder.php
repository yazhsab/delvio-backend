<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\User;
use App\Models\PaymentMethod;
use App\Models\PackageType;

class MediaTableSeeder extends Seeder
{
    /**
     * Seed sample images for all models using Spatie Media Library.
     * Generates unique colored placeholder images with labels using PHP GD.
     */
    public function run(): void
    {
        // Clean up existing media
        DB::table('media')->delete();
        // Clean the media storage directory
        $mediaPath = storage_path('app/public');
        if (File::isDirectory($mediaPath)) {
            foreach (File::directories($mediaPath) as $dir) {
                $basename = basename($dir);
                // Only delete numeric directories (Spatie media IDs)
                if (is_numeric($basename)) {
                    File::deleteDirectory($dir);
                }
            }
        }

        $tempDir = storage_path('app/temp-seed-images');
        File::ensureDirectoryExists($tempDir);

        // =========================================
        // CATEGORIES
        // =========================================
        $categoryColors = [
            'South Indian' => ['#E65100', '#FFF3E0'],       // Deep orange
            'North Indian' => ['#BF360C', '#FBE9E7'],       // Red-orange
            'Biryani & Rice' => ['#F57F17', '#FFF9C4'],     // Amber
            'Chinese & Indo-Chinese' => ['#D32F2F', '#FFEBEE'], // Red
            'Desserts & Sweets' => ['#AD1457', '#FCE4EC'],  // Pink
            'Beverages & Juices' => ['#00838F', '#E0F7FA'], // Cyan
            'Rice & Grains' => ['#33691E', '#F1F8E9'],      // Light green
            'Spices & Masala' => ['#E65100', '#FFF3E0'],     // Orange
            'Vegetables' => ['#1B5E20', '#E8F5E9'],         // Green
            'Fruits' => ['#F9A825', '#FFF9C4'],             // Yellow
            'Dairy & Eggs' => ['#0277BD', '#E1F5FE'],       // Light blue
            'Cooking Oil' => ['#FF8F00', '#FFF8E1'],        // Amber
            'Snacks & Packaged' => ['#6A1B9A', '#F3E5F5'],  // Purple
            'Medicines' => ['#1565C0', '#E3F2FD'],          // Blue
            'Ayurvedic & Herbal' => ['#2E7D32', '#E8F5E9'], // Green
            'Personal Care' => ['#C2185B', '#FCE4EC'],      // Pink
            'Baby Care' => ['#5C6BC0', '#E8EAF6'],          // Indigo
            'Documents' => ['#455A64', '#ECEFF1'],           // Blue-grey
            'Parcel' => ['#795548', '#EFEBE9'],              // Brown
            'Fragile Items' => ['#F44336', '#FFEBEE'],       // Red
        ];

        $categories = Category::all();
        foreach ($categories as $cat) {
            $colors = $categoryColors[$cat->name] ?? ['#21a179', '#E8F5E9'];
            $path = $this->generateImage($tempDir, $cat->name, $colors[0], $colors[1], 400, 300);
            $cat->addMedia($path)->toMediaCollection('default');
        }
        $this->command->info('Category images seeded (' . $categories->count() . ')');

        // =========================================
        // VENDORS
        // =========================================
        $vendorColors = [
            'Saravana Bhavan' => '#E65100',
            'Dindigul Thalappakatti' => '#BF360C',
            'Annapoorna Sweets' => '#AD1457',
            'Pazhamudir Nilayam' => '#2E7D32',
            'Nilgiris Supermarket' => '#1565C0',
            'Apollo Pharmacy' => '#00695C',
            'Chennai Express Courier' => '#4527A0',
            'TN Swift Parcels' => '#37474F',
        ];

        $vendors = Vendor::all();
        foreach ($vendors as $vendor) {
            $bgColor = $vendorColors[$vendor->name] ?? '#21a179';
            // Logo (square)
            $logoPath = $this->generateImage($tempDir, $this->getInitials($vendor->name), $bgColor, '#FFFFFF', 200, 200, true);
            $vendor->addMedia($logoPath)->toMediaCollection('logo');
            // Feature image (wide)
            $featurePath = $this->generateImage($tempDir, $vendor->name, $bgColor, '#FFFFFF', 800, 400);
            $vendor->addMedia($featurePath)->toMediaCollection('feature_image');
        }
        $this->command->info('Vendor images seeded (' . $vendors->count() . ' logos + features)');

        // =========================================
        // PRODUCTS
        // =========================================
        $productTypeColors = [
            1 => '#E65100',  // Saravana Bhavan (food)
            2 => '#BF360C',  // Thalappakatti (food)
            3 => '#AD1457',  // Annapoorna (sweets)
            4 => '#2E7D32',  // Pazhamudir (grocery)
            5 => '#1565C0',  // Nilgiris (grocery)
            6 => '#00695C',  // Apollo (pharmacy)
        ];

        $products = Product::all();
        foreach ($products as $product) {
            $bgColor = $productTypeColors[$product->vendor_id] ?? '#607D8B';
            $shortName = strlen($product->name) > 20 ? substr($product->name, 0, 20) . '..' : $product->name;
            $path = $this->generateImage($tempDir, $shortName, $bgColor, '#FFFFFF', 300, 300);
            $product->addMedia($path)->toMediaCollection('default');
        }
        $this->command->info('Product images seeded (' . $products->count() . ')');

        // =========================================
        // USERS
        // =========================================
        $userColors = [
            'admin' => '#1B5E20',
            'manager' => '#0D47A1',
            'driver' => '#E65100',
            'client' => '#4A148C',
        ];

        $users = User::all();
        foreach ($users as $user) {
            $roles = $user->getRoleNames();
            $role = $roles->first() ?? 'client';
            $bgColor = $userColors[$role] ?? '#455A64';
            $path = $this->generateImage($tempDir, $this->getInitials($user->name), $bgColor, '#FFFFFF', 200, 200, true);
            $user->addMedia($path)->toMediaCollection('profile');
        }
        $this->command->info('User profile images seeded (' . $users->count() . ')');

        // =========================================
        // PAYMENT METHODS
        // =========================================
        $pmColors = [
            'Cash on Delivery' => '#2E7D32',
            'RazorPay (UPI/Card/NetBanking)' => '#1565C0',
            'Wallet' => '#6A1B9A',
        ];

        $paymentMethods = PaymentMethod::all();
        foreach ($paymentMethods as $pm) {
            $bgColor = $pmColors[$pm->name] ?? '#455A64';
            $path = $this->generateImage($tempDir, $pm->name, $bgColor, '#FFFFFF', 300, 200);
            $pm->addMedia($path)->toMediaCollection('default');
        }
        $this->command->info('Payment method images seeded (' . $paymentMethods->count() . ')');

        // =========================================
        // PACKAGE TYPES
        // =========================================
        $ptColors = [
            'Documents' => '#455A64',
            'Small Parcel' => '#795548',
            'Medium Parcel' => '#5D4037',
            'Fragile / Special' => '#D32F2F',
        ];

        $packageTypes = PackageType::all();
        foreach ($packageTypes as $pt) {
            $bgColor = $ptColors[$pt->name] ?? '#607D8B';
            $path = $this->generateImage($tempDir, $pt->name, $bgColor, '#FFFFFF', 400, 300);
            $pt->addMedia($path)->toMediaCollection('default');
        }
        $this->command->info('Package type images seeded (' . $packageTypes->count() . ')');

        // Clean up temp directory
        File::deleteDirectory($tempDir);
        $this->command->info('Temp images cleaned up');
    }

    /**
     * Generate a placeholder image with text using GD.
     */
    private function generateImage(
        string $dir,
        string $text,
        string $bgHex,
        string $textHex,
        int $width,
        int $height,
        bool $isCircleStyle = false
    ): string {
        $img = imagecreatetruecolor($width, $height);

        // Parse colors
        $bg = $this->hexToRgb($bgHex);
        $textColor = $this->hexToRgb($textHex);

        $bgColor = imagecolorallocate($img, $bg['r'], $bg['g'], $bg['b']);
        $fgColor = imagecolorallocate($img, $textColor['r'], $textColor['g'], $textColor['b']);

        // Fill background
        imagefill($img, 0, 0, $bgColor);

        if ($isCircleStyle) {
            // Draw a lighter circle in the center
            $lighter = imagecolorallocatealpha($img, 255, 255, 255, 100);
            $cx = (int)($width / 2);
            $cy = (int)($height / 2);
            $radius = (int)(min($width, $height) * 0.4);
            imagefilledellipse($img, $cx, $cy, $radius * 2, $radius * 2, $lighter);
        }

        // Add subtle pattern (diagonal lines)
        $patternColor = imagecolorallocatealpha($img, 255, 255, 255, 115);
        for ($i = -$height; $i < $width + $height; $i += 20) {
            imageline($img, $i, 0, $i + $height, $height, $patternColor);
        }

        // Calculate font size based on image and text
        $fontSize = $isCircleStyle ? (int)($width * 0.3) : max(10, min(24, (int)($width / max(1, strlen($text)) * 1.5)));
        $fontSize = min($fontSize, (int)($height * 0.3));

        // Use built-in GD font (1-5 scale)
        $gdFont = 5; // Largest built-in font
        $charWidth = imagefontwidth($gdFont);
        $charHeight = imagefontheight($gdFont);

        // Word-wrap for long text
        $maxCharsPerLine = max(1, (int)(($width - 20) / $charWidth));
        $lines = [];
        if (strlen($text) > $maxCharsPerLine) {
            $words = explode(' ', $text);
            $currentLine = '';
            foreach ($words as $word) {
                if (strlen($currentLine . ' ' . $word) > $maxCharsPerLine && $currentLine !== '') {
                    $lines[] = trim($currentLine);
                    $currentLine = $word;
                } else {
                    $currentLine .= ($currentLine ? ' ' : '') . $word;
                }
            }
            if ($currentLine) {
                $lines[] = trim($currentLine);
            }
        } else {
            $lines[] = $text;
        }

        // Draw text lines centered
        $totalTextHeight = count($lines) * ($charHeight + 4);
        $startY = (int)(($height - $totalTextHeight) / 2);

        foreach ($lines as $i => $line) {
            $lineWidth = strlen($line) * $charWidth;
            $x = max(5, (int)(($width - $lineWidth) / 2));
            $y = $startY + $i * ($charHeight + 4);
            imagestring($img, $gdFont, $x, $y, $line, $fgColor);
        }

        // Save
        $filename = preg_replace('/[^a-zA-Z0-9]/', '_', $text) . '_' . uniqid() . '.png';
        $path = $dir . '/' . $filename;
        imagepng($img, $path);
        imagedestroy($img);

        return $path;
    }

    /**
     * Get initials from a name (e.g., "Saravana Bhavan" → "SB").
     */
    private function getInitials(string $name): string
    {
        $words = explode(' ', $name);
        $initials = '';
        foreach ($words as $word) {
            if (strlen($word) > 0 && ctype_alpha($word[0])) {
                $initials .= strtoupper($word[0]);
            }
            if (strlen($initials) >= 2) break;
        }
        return $initials ?: strtoupper(substr($name, 0, 2));
    }

    /**
     * Convert hex color to RGB.
     */
    private function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        return [
            'r' => hexdec(substr($hex, 0, 2)),
            'g' => hexdec(substr($hex, 2, 2)),
            'b' => hexdec(substr($hex, 4, 2)),
        ];
    }
}

#!/bin/bash
# Port Laravel 8 controllers to Laravel 12 style
# Run this script from the fuodz-v2 project root

BASE_DIR="/Users/prabakarankannan/Downloads/fuodz-v2"

# 1. Update base Controller.php - Laravel 12 style (abstract, no traits, no BaseController)
cat > "$BASE_DIR/app/Http/Controllers/Controller.php" << 'EOF'
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;

abstract class Controller
{
    public $perPage = 10;

    public function readalbeError($validator)
    {
        return Arr::first(Arr::flatten($validator->messages()->get('*')));
    }
}
EOF

echo "Updated: Controller.php"

# 2. Fix method casing in AuthController.php
# firstorfail() -> firstOrFail()
# Save() -> save()
# \Expection -> \Exception
sed -i '' 's/->firstorfail()/->firstOrFail()/g' "$BASE_DIR/app/Http/Controllers/API/AuthController.php"
sed -i '' 's/->Save()/->save()/g' "$BASE_DIR/app/Http/Controllers/API/AuthController.php"
sed -i '' 's/\\Expection/\\Exception/g' "$BASE_DIR/app/Http/Controllers/API/AuthController.php"
echo "Updated: AuthController.php"

# 3. Fix method casing in CouponController.php
# firstorfail() -> firstOrFail()
sed -i '' 's/->firstorfail()/->firstOrFail()/g' "$BASE_DIR/app/Http/Controllers/API/CouponController.php"
echo "Updated: CouponController.php"

# 4. Fix method casing in DeliveryAddressController.php
# firstorfail() -> firstOrFail()
sed -i '' 's/->firstorfail()/->firstOrFail()/g' "$BASE_DIR/app/Http/Controllers/API/DeliveryAddressController.php"
echo "Updated: DeliveryAddressController.php"

# 5. Fix method casing in FavouriteController.php
# firstorfail() -> firstOrFail()
sed -i '' 's/->firstorfail()/->firstOrFail()/g' "$BASE_DIR/app/Http/Controllers/API/FavouriteController.php"
echo "Updated: FavouriteController.php"

# 6. Fix method casing in OrderController.php
# new order() -> new Order()
sed -i '' 's/new order()/new Order()/g' "$BASE_DIR/app/Http/Controllers/API/OrderController.php"
echo "Updated: OrderController.php"

# 7. Fix method casing in ProductController.php
# findorfail() -> findOrFail()
sed -i '' 's/->findorfail(/->findOrFail(/g' "$BASE_DIR/app/Http/Controllers/API/ProductController.php"
echo "Updated: ProductController.php"

# 8. Fix method casing in VendorController.php
# findorfail() -> findOrFail()
sed -i '' 's/->findorfail(/->findOrFail(/g' "$BASE_DIR/app/Http/Controllers/API/VendorController.php"
echo "Updated: VendorController.php"

# 9. Create Resources directory if it doesn't exist
mkdir -p "$BASE_DIR/app/Http/Resources"

# 10. Write BannerResource.php
cat > "$BASE_DIR/app/Http/Resources/BannerResource.php" << 'EOF'
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => new CategoryResource($this->category),
            'photo' => $this->photo,
        ];
    }
}
EOF
echo "Updated: BannerResource.php"

# 11. Write CategoryResource.php
cat > "$BASE_DIR/app/Http/Resources/CategoryResource.php" << 'EOF'
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'photo' => $this->photo,
        ];
    }
}
EOF
echo "Updated: CategoryResource.php"

# 12. Write ProductResource.php
cat > "$BASE_DIR/app/Http/Resources/ProductResource.php" << 'EOF'
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => new CategoryResource($this->category),
            'photo' => $this->photo,
        ];
    }
}
EOF
echo "Updated: ProductResource.php"

echo ""
echo "=== All controllers and resources have been ported! ==="
echo ""
echo "Summary of changes:"
echo "  - Controller.php: Removed old Laravel 8 traits, made abstract (Laravel 12 style)"
echo "  - AuthController.php: Fixed firstorfail()->firstOrFail(), Save()->save(), Expection->Exception"
echo "  - CouponController.php: Fixed firstorfail()->firstOrFail()"
echo "  - DeliveryAddressController.php: Fixed firstorfail()->firstOrFail()"
echo "  - FavouriteController.php: Fixed firstorfail()->firstOrFail()"
echo "  - OrderController.php: Fixed new order()->new Order()"
echo "  - ProductController.php: Fixed findorfail()->findOrFail()"
echo "  - VendorController.php: Fixed findorfail()->findOrFail()"
echo "  - BannerResource.php: Updated to Laravel 12 style (typed Request param, return type)"
echo "  - CategoryResource.php: Updated to Laravel 12 style"
echo "  - ProductResource.php: Updated to Laravel 12 style"
echo ""
echo "Files that required no changes (already correct):"
echo "  - AppSettingsController.php"
echo "  - BannerController.php"
echo "  - CategoryController.php"
echo "  - ChatNotificationController.php"
echo "  - EarningController.php"
echo "  - OrderPaymentCallbackController.php"
echo "  - PackageOrderController.php"
echo "  - PackageTypeController.php"
echo "  - PaymentMethodController.php"
echo "  - RatingController.php"
echo "  - SearchController.php"
echo "  - UserController.php"
echo "  - VendorPackageTypePricingController.php"
echo "  - WalletController.php"

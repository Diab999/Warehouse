# Warehouse & Purchasing System Documentation

## Table of Contents
1. [System Overview](#system-overview)
2. [Technology Stack](#technology-stack)
3. [User Roles & Permissions](#user-roles--permissions)
4. [Core Features](#core-features)
5. [Database Schema](#database-schema)
6. [API Endpoints](#api-endpoints)
7. [Installation & Setup](#installation--setup)
8. [Usage Guide](#usage-guide)
9. [Troubleshooting](#troubleshooting)

## System Overview

The Warehouse & Purchasing System is a comprehensive inventory management solution built with Laravel and Filament. It provides complete control over warehouse operations, purchase management, supplier relationships, and inventory tracking with multi-warehouse support.

### Key Capabilities
- **Multi-Warehouse Management**: Support for multiple warehouses with individual stock tracking
- **Purchase Order Management**: Complete purchase workflow from supplier to warehouse
- **Inventory Tracking**: Real-time stock levels with weighted average costing
- **Supplier Management**: Comprehensive supplier database with purchase history
- **User Role Management**: Role-based access control (Super Admin, Admin, User)
- **Product Management**: Complete product catalog with categories, brands, and units

## Technology Stack

### Backend
- **Framework**: Laravel 12.34.0
- **Admin Panel**: Filament v4
- **Database**: MySQL
- **PHP Version**: 8.2.12
- **Authentication**: Laravel's built-in authentication with Spatie Laravel Permission

### Frontend
- **Admin Interface**: Filament v4 (Livewire-based)
- **Icons**: Heroicons
- **Styling**: Tailwind CSS (via Filament)

### Key Packages
- `spatie/laravel-permission`: Role and permission management
- `filament/filament`: Admin panel framework
- `livewire/livewire`: Dynamic UI components

## User Roles & Permissions

### Super Admin
- **Full System Access**: Complete control over all system features
- **User Management**: Can create, update, and delete Admins and Users
- **System Settings**: Manage global configurations and warehouse settings
- **Multi-Warehouse Access**: Can manage products across all warehouses
- **Purchase Management**: Full access to all purchase operations

### Admin
- **Limited Dashboard Access**: Access to assigned warehouse data only
- **Warehouse-Specific Operations**: Manage products, purchases, and stock for assigned warehouses
- **Supplier Management**: Can manage suppliers and purchase orders
- **No User Management**: Cannot manage other Admins or Super Admins
- **Restricted Access**: Limited to warehouses assigned to their account

### User
- **Frontend Access**: Uses the front-end system (React/Vue - not implemented yet)
- **Limited Operations**: Browse items, submit purchase requests, view transactions
- **No Admin Access**: Cannot access the Filament admin panel

## Core Features

### 1. Warehouse Management

#### Warehouse Resource
- **Location**: `app/Filament/Resources/WarehouseResource.php`
- **Features**:
  - Create, edit, and delete warehouses
  - Assign users to warehouses
  - Track warehouse status (active/inactive)
  - View warehouse-specific product inventory

#### Warehouse Model
- **Location**: `app/Models/Warehouse.php`
- **Relationships**:
  - `belongsToMany` with Users (many-to-many)
  - `belongsToMany` with Products (through pivot table with quantity)
  - `belongsTo` with User (creator)

### 2. Product Management

#### Product Resource
- **Location**: `app/Filament/Resources/ProductResource.php`
- **Features**:
  - Complete product catalog management
  - Multi-warehouse stock tracking
  - Weighted average cost calculation
  - Product image upload
  - SKU and barcode management

#### Product Model
- **Location**: `app/Models/Product.php`
- **Key Fields**:
  - `name`: Product name (required, unique)
  - `sku`: Stock Keeping Unit (unique, nullable)
  - `barcode`: Product barcode (nullable)
  - `category_id`: Foreign key to categories
  - `brand_id`: Foreign key to brands
  - `unit_id`: Foreign key to units
  - `purchase_price`: Estimated purchase price
  - `average_cost`: Calculated weighted average cost
  - `selling_price`: Retail price
  - `minimum_stock_threshold`: Reorder point
  - `reorder_quantity`: Suggested reorder amount
  - `is_active`: Product status

#### Product Relationships
- `belongsTo` Category, Brand, Unit
- `belongsToMany` Warehouses (with quantity pivot)
- `hasMany` PurchaseItems

#### Computed Attributes
- `total_stock`: Sum of quantities across all warehouses
- `isBelowMinimumThreshold()`: Checks if stock is below threshold

### 3. Purchase Management

#### Purchase Resource
- **Location**: `app/Filament/Resources/PurchaseResource.php`
- **Features**:
  - Complete purchase order management
  - Multi-warehouse distribution
  - Automatic total calculation
  - Payment status tracking
  - Supplier integration

#### Purchase Model
- **Location**: `app/Models/Purchase.php`
- **Key Fields**:
  - `supplier_id`: Foreign key to suppliers
  - `warehouse_id`: Primary warehouse (for backward compatibility)
  - `warehouse_ids`: JSON array of warehouse IDs
  - `invoice_number`: Unique invoice identifier
  - `total_amount`: Calculated total
  - `paid_amount`: Amount paid
  - `remaining_amount`: Outstanding balance
  - `status`: Payment status (paid/partially_paid/unpaid)
  - `purchase_date`: Date of purchase
  - `notes`: Additional notes

#### Purchase Items (Relation Manager)
- **Location**: `app/Filament/Resources/PurchaseResource/RelationManagers/PurchaseItemsRelationManager.php`
- **Features**:
  - Add multiple products to a purchase
  - Warehouse quantity distribution
  - Real-time validation
  - Automatic stock updates

#### Purchase Item Model
- **Location**: `app/Models/PurchaseItem.php`
- **Key Fields**:
  - `purchase_id`: Foreign key to purchase
  - `product_id`: Foreign key to product
  - `quantity`: Item quantity
  - `unit_price`: Price per unit
  - `subtotal`: Calculated subtotal (quantity × unit_price)

### 4. Supplier Management

#### Supplier Resource
- **Location**: `app/Filament/Resources/SupplierResource.php`
- **Features**:
  - Complete supplier database
  - Purchase history tracking
  - Contact information management
  - Tax number tracking
  - Status management

#### Supplier Model
- **Location**: `app/Models/Supplier.php`
- **Key Fields**:
  - `name`: Supplier name (required)
  - `phone`: Contact phone (required)
  - `email`: Email address (nullable)
  - `company_name`: Company name (nullable)
  - `address`: Physical address (nullable)
  - `tax_number`: Tax identification number (nullable)
  - `status`: Active/Inactive status
  - `created_by`: User who created the supplier

#### Supplier Relationships
- `belongsTo` User (creator)
- `hasMany` Purchases

### 5. Supporting Resources

#### Category Resource
- **Location**: `app/Filament/Resources/CategoryResource.php`
- **Features**:
  - Product categorization
  - Active/inactive status
  - Description management

#### Brand Resource
- **Location**: `app/Filament/Resources/BrandResource.php`
- **Features**:
  - Brand management
  - Logo upload
  - Status tracking

#### Unit Resource
- **Location**: `app/Filament/Resources/UnitResource.php`
- **Features**:
  - Measurement unit management
  - Symbol support (kg, pc, L, etc.)
  - Product unit assignment

## Database Schema

### Core Tables

#### users
```sql
- id (primary key)
- name
- email (unique)
- email_verified_at
- password
- remember_token
- created_at
- updated_at
```

#### warehouses
```sql
- id (primary key)
- name
- location
- status (active/inactive)
- created_by (foreign key to users)
- created_at
- updated_at
```

#### products
```sql
- id (primary key)
- name (unique)
- sku (unique, nullable)
- barcode (nullable)
- category_id (foreign key)
- brand_id (foreign key)
- unit_id (foreign key)
- purchase_price (decimal)
- average_cost (decimal)
- selling_price (decimal)
- minimum_stock_threshold (integer)
- reorder_quantity (integer)
- description (text, nullable)
- image (nullable)
- is_active (boolean)
- created_at
- updated_at
```

#### suppliers
```sql
- id (primary key)
- name
- phone
- email (nullable)
- company_name (nullable)
- address (nullable)
- tax_number (nullable)
- status (enum: active/inactive)
- created_by (foreign key to users)
- notes (text, nullable)
- created_at
- updated_at
```

#### purchases
```sql
- id (primary key)
- supplier_id (foreign key)
- warehouse_id (foreign key, nullable)
- warehouse_ids (json, nullable)
- invoice_number (unique)
- total_amount (decimal)
- paid_amount (decimal)
- remaining_amount (decimal)
- status (enum: paid/partially_paid/unpaid)
- purchase_date (date)
- notes (text, nullable)
- created_at
- updated_at
```

#### purchase_items
```sql
- id (primary key)
- purchase_id (foreign key)
- product_id (foreign key)
- quantity (decimal)
- unit_price (decimal)
- subtotal (decimal)
- created_at
- updated_at
```

### Pivot Tables

#### user_warehouse
```sql
- user_id (foreign key)
- warehouse_id (foreign key)
- created_at
- updated_at
```

#### product_warehouse
```sql
- product_id (foreign key)
- warehouse_id (foreign key)
- quantity (decimal)
- created_at
- updated_at
```

## Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- MySQL 8.0 or higher
- Composer
- Node.js (for frontend assets)

### Installation Steps

1. **Clone the Repository**
   ```bash
   git clone <repository-url>
   cd warehouse-system
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Create Admin User**
   ```bash
   php artisan make:filament-user
   ```

6. **Build Assets**
   ```bash
   npm run build
   ```

7. **Start Development Server**
   ```bash
   php artisan serve
   ```

## Usage Guide

### Getting Started

1. **Access Admin Panel**
   - Navigate to `http://localhost:8000/admin`
   - Login with your admin credentials

2. **Initial Setup**
   - Create warehouses
   - Add suppliers
   - Create product categories, brands, and units
   - Add products to the system

### Creating a Purchase Order

1. **Navigate to Purchases**
   - Go to "Purchasing" → "Purchases"
   - Click "Create Purchase"

2. **Fill Purchase Details**
   - Select supplier
   - Choose warehouse(s)
   - Enter invoice number
   - Set purchase date
   - Add notes (optional)

3. **Add Purchase Items**
   - Click "Add Item" in the Purchase Items section
   - Select product
   - Enter quantity and unit price
   - Distribute quantities across warehouses
   - Save item

4. **Complete Purchase**
   - Review total amount
   - Set paid amount
   - Save purchase

### Managing Inventory

1. **View Product Stock**
   - Go to "Products Management" → "Products"
   - View total stock across all warehouses
   - Check minimum threshold warnings

2. **Update Stock Levels**
   - Stock is automatically updated when purchases are created
   - Use the weighted average method for cost calculation

### User Management

1. **Create Users**
   - Go to "System" → "Users"
   - Click "Create User"
   - Assign roles and warehouses

2. **Role Assignment**
   - Super Admin: Full system access
   - Admin: Warehouse-specific access
   - User: Frontend access only

## Advanced Features

### Multi-Warehouse Distribution

When creating purchase items, the system allows distribution of quantities across multiple warehouses:

1. **Equal Distribution**: Quantities are distributed equally among selected warehouses
2. **Custom Distribution**: Users can specify exact quantities per warehouse
3. **Validation**: System ensures total distributed quantity equals total item quantity

### Weighted Average Costing

The system automatically calculates weighted average cost for products:

```php
$oldQty = $product->quantity ?? 0;
$oldPrice = $product->average_cost ?? $product->purchase_price ?? 0;
$totalOldValue = $oldQty * $oldPrice;
$totalNewValue = $item->quantity * $item->unit_price;
$newTotalQty = $oldQty + $item->quantity;
$newAverageCost = $newTotalQty > 0 ? ($totalOldValue + $totalNewValue) / $newTotalQty : $item->unit_price;
```

### Validation Rules

#### Purchase Item Validation
- Total quantity must equal sum of warehouse quantities
- Cannot exceed or fall short of total quantity
- Real-time validation with user-friendly error messages

#### Product Validation
- Product names must be unique
- SKU must be unique (if provided)
- Required fields validation
- Image upload validation

## Troubleshooting

### Common Issues

#### 1. Empty Fields When Editing Purchase Items
**Problem**: Total Quantity and Unit Price fields show empty when editing
**Solution**: Ensure `fillForm` method loads all required fields:
```php
$data['product_id'] = $purchaseItem->product_id;
$data['quantity'] = $purchaseItem->quantity;
$data['unit_price'] = $purchaseItem->unit_price;
```

#### 2. Warehouse Quantities Not Displaying
**Problem**: Warehouse distribution not showing when editing
**Solution**: Check that `fillForm` method properly loads warehouse quantities:
```php
$data['warehouse_quantities'] = $warehouseQuantities;
```

#### 3. Validation Errors
**Problem**: Form validation not working properly
**Solution**: Ensure validation rules are applied correctly in action hooks:
```php
->before(function (array $data) {
    // Validation logic here
})
```

#### 4. Permission Errors
**Problem**: Users cannot access certain features
**Solution**: Check role assignments and permissions:
```bash
php artisan permission:create-role "Admin"
php artisan permission:create-permission "manage products"
```

### Performance Optimization

1. **Database Indexing**
   - Ensure proper indexes on foreign keys
   - Index frequently queried fields

2. **Caching**
   - Use Laravel's caching for frequently accessed data
   - Cache product stock calculations

3. **Query Optimization**
   - Use eager loading for relationships
   - Optimize warehouse quantity calculations

## Security Considerations

### Authentication & Authorization
- Laravel's built-in authentication
- Spatie Laravel Permission for role management
- CSRF protection on all forms
- SQL injection prevention through Eloquent ORM

### Data Validation
- Server-side validation on all forms
- Input sanitization
- File upload security

### Access Control
- Role-based access control
- Warehouse-specific data isolation
- Admin-only system settings

## Future Enhancements

### Planned Features
1. **Sales Management**: Complete sales order processing
2. **Reporting Dashboard**: Analytics and reporting features
3. **Barcode Scanning**: Mobile barcode scanning support
4. **API Integration**: RESTful API for external integrations
5. **Mobile App**: React Native mobile application
6. **Advanced Reporting**: Custom report builder
7. **Inventory Forecasting**: Demand prediction algorithms
8. **Multi-Currency Support**: International currency handling

### Technical Improvements
1. **Real-time Updates**: WebSocket integration for live updates
2. **Advanced Search**: Elasticsearch integration
3. **Backup System**: Automated database backups
4. **Monitoring**: Application performance monitoring
5. **Testing**: Comprehensive test coverage

## Support & Maintenance

### Regular Maintenance Tasks
1. **Database Optimization**: Regular index maintenance
2. **Log Monitoring**: Check application logs for errors
3. **Backup Verification**: Ensure backups are working
4. **Security Updates**: Keep dependencies updated
5. **Performance Monitoring**: Monitor system performance

### Contact Information
- **Developer**: [Your Name]
- **Email**: [Your Email]
- **Documentation**: This file
- **Version**: 1.0.0
- **Last Updated**: [Current Date]

---

*This documentation covers the current state of the Warehouse & Purchasing System. For updates and additional features, please refer to the latest version of this document.*

# LANMIC INTERNAL REQUISITION MANAGEMENT SYSTEM
## Technical Documentation

---

## Table of Contents
1. [Project Overview](#project-overview)
2. [System Architecture](#system-architecture)
3. [Database Schema](#database-schema)
4. [Models and Relationships](#models-and-relationships)
5. [Controllers and Business Logic](#controllers-and-business-logic)
6. [Local Transactions](#6-local-transactions)
7. [Permission System](#permission-system)
8. [Complete Workflows](#complete-workflows)
9. [API Endpoints](#api-endpoints)
10. [Deployment Guide](#deployment-guide)

---

## 1. Project Overview

A standalone Laravel 12 application for requisitions, approvals, issuing, returns, purchase order tracking, permissions, and reports. All transactions are stored in the application database. Items, locations, quantities, and unit prices are entered locally.

The project uses PHP 8.2+, Laravel UI, Blade, Bootstrap, Vite, and Laravel Excel. SQLite is the local development database.

## 2. System Architecture

Browser → Laravel routes and permission middleware → controllers and Eloquent models → local database.

There are no ERP HTTP clients, remote stock checks, external adjustment posts, scheduled catalogue syncs, or GL account workflows. CatalogService supplies location suggestions from locally recorded requisition items, issued items, and an optional locations.json file in the configured storage disk.

## 3. Database Schema

### Authentication & Authorization Tables

#### users
```sql
id (PK)
name
email (unique)
password
status (default: 'active')
created_at, updated_at
created_by, updated_by
```

#### roles
```sql
id (PK)
name (unique)
description
status
created_at, updated_at
created_by, updated_by
```

#### permissions
```sql
id (PK)
name (unique)
module (dashboard, users, requisitions, etc.)
description
status
created_at, updated_at
created_by, updated_by
```

#### Pivot Tables
```sql
role_user (user_id, role_id)
permission_role (permission_id, role_id)
permission_user (user_id, permission_id) -- Direct permissions
```

### Organizational Structure Tables

#### departments
```sql
id (PK)
name
short_code (unique)
description
status
created_at, updated_at
created_by, updated_by
```

#### sub_departments
```sql
id (PK)
name
short_code (unique)
description
status
created_at, updated_at
created_by, updated_by
```

#### divisions
```sql
id (PK)
name
short_code (unique)
description
status
created_at, updated_at
created_by, updated_by
```

#### Pivot Tables
```sql
department_sub_department (department_id, sub_department_id)
division_sub_department (division_id, sub_department_id)
```

**Relationships**:
- Department ↔ Sub-Department (Many-to-Many)
- Sub-Department ↔ Division (Many-to-Many)

### Requisition System Tables

#### requisitions
```sql
id (PK)
requisition_number (unique) -- Format: REQ-YYYYMM-0001
user_id (FK → users)
department_id (FK → departments)
sub_department_id (FK → sub_departments)
division_id (FK → divisions)
approve_status (pending|approved|rejected)
approved_by (FK → users, nullable)
approved_at (nullable)
clear_status (pending|cleared)
cleared_by (FK → users, nullable)
cleared_at (nullable)
rejection_reason (text, nullable)
notes (text, nullable)
status (active|delete) -- Soft delete
created_at, updated_at
created_by, updated_by
```

#### requisition_items
```sql
id (PK)
requisition_id (FK → requisitions)
item_name
item_category
unit
quantity
specifications (nullable)
status (active|delete|rejected)
created_at, updated_at
created_by, updated_by
```

#### requisition_issued_items
```sql
id (PK)
requisition_id (FK → requisitions)
requisition_item_id (FK → requisition_items)
item_code
item_name
item_category
unit
issued_quantity
total_price (calculated)
notes (nullable)
issued_by (FK → users)
issued_at
status (active|delete)
created_at, updated_at
created_by, updated_by
```

#### purchase_order_items
```sql
id (PK)
requisition_id (FK → requisitions)
location_code
item_code
item_name
item_category
unit
quantity
status (pending|cleared)
cleared_by (FK → users, nullable)
cleared_at (nullable)
created_at, updated_at
created_by, updated_by
```
**Purpose**: Items that need to be purchased (not in stock)

### Returns System Tables

#### returns
```sql
id (PK)
requisition_id (FK → requisitions, nullable)
returned_by (FK → users)
returned_at
status (pending|cleared|delete)
created_at, updated_at
created_by, updated_by
```

#### return_items
```sql
id (PK)
return_id (FK → returns)
requisition_issued_item_id (FK → requisition_issued_items)
return_type ('used' | 'same')
location_code (return location)
item_code
item_name
item_category
unit
quantity (return quantity)
approve_status (pending|approved|rejected|partial)
approved_by (FK → users, nullable)
approved_at (nullable)
notes (user notes, nullable)
admin_note (admin notes, nullable)
status (active|delete)
created_at, updated_at
created_by, updated_by
```

#### grn_items (Goods Return Note)
```sql
id (PK)
return_id (FK → returns)
return_item_id (FK → return_items)
item_code
item_name
item_category
unit
location_code (GRN location)
total_price (calculated)
grn_quantity (quantity returned to stock)
processed_by (FK → users)
processed_at
status (active|delete)
created_at, updated_at
created_by, updated_by
```

#### scrap_items
```sql
id (PK)
return_id (FK → returns)
return_item_id (FK → return_items)
item_code
item_name
item_category
unit
location_code (original location)
unit_price (from return context)
total_price (calculated)
scrap_quantity (quantity scrapped)
processed_by (FK → users)
processed_at
status (active|delete)
created_at, updated_at
created_by, updated_by
```

---

## 4. Models and Relationships

### User Model

**Location**: `app/Models/User.php`

**Relationships**:
```php
// Many-to-Many with Role
public function roles()
{
    return $this->belongsToMany(Role::class, 'role_user');
}

// Many-to-Many with Permission (direct permissions)
public function permissions()
{
    return $this->belongsToMany(Permission::class, 'permission_user');
}

// One-to-Many with Requisition
public function requisitions()
{
    return $this->hasMany(Requisition::class);
}
```

**Key Methods**:
```php
// Check if user has specific role
public function hasRole($role): bool

// Check if user has any of given roles
public function hasAnyRole(array $roles): bool

// Get all permissions (role-based + direct)
public function getAllPermissions(): Collection

// Check if user has specific permission
public function hasPermission($permission): bool

// Check if user has any of given permissions
public function hasAnyPermission(array $permissions): bool
```

### Requisition Model

**Location**: `app/Models/Requisition.php`

**Relationships**:
```php
public function user()              // belongsTo(User) - creator
public function department()        // belongsTo(Department)
public function subDepartment()     // belongsTo(SubDepartment)
public function division()          // belongsTo(Division)
public function approvedBy()        // belongsTo(User)
public function clearedBy()         // belongsTo(User)
public function items()             // hasMany(RequisitionItem)
public function issuedItems()       // hasMany(RequisitionIssuedItem)
public function purchaseOrderItems()// hasMany(PurchaseOrderItem)
public function returns()           // hasMany(ReturnModel)
```

**Scopes**:
```php
public function scopePending($query)   // approve_status='pending'
public function scopeApproved($query)  // approve_status='approved'
public function scopeRejected($query)  // approve_status='rejected'
public function scopeActive($query)    // status='active'
```

**Static Methods**:
```php
public static function generateRequisitionNumber(): string
// Returns: REQ-YYYYMM-0001 (auto-incremented)
```

### RequisitionItem Model

**Location**: `app/Models/RequisitionItem.php`

**Relationships**:
```php
public function requisition()    // belongsTo(Requisition)
public function issuedItems()    // hasMany(RequisitionIssuedItem)
```

**Accessors**:
```php
// Get remaining quantity to be issued
public function getRemainingQuantityAttribute(): float
// Returns: requested quantity - total issued

// Check if item fully issued
public function isFullyIssued(): bool
```

### RequisitionIssuedItem Model

**Location**: `app/Models/RequisitionIssuedItem.php`

**Relationships**:
```php
public function requisition()       // belongsTo(Requisition)
public function requisitionItem()   // belongsTo(RequisitionItem)
public function issuedBy()          // belongsTo(User)
public function returnItems()       // hasMany(ReturnItem)
```

### ReturnModel Model

**Location**: `app/Models/ReturnModel.php`

**Relationships**:
```php
public function requisition()   // belongsTo(Requisition)
public function returnedBy()    // belongsTo(User)
public function items()         // hasMany(ReturnItem)
public function grnItems()      // hasMany(GrnItem)
public function scrapItems()    // hasMany(ScrapItem)
```

**Scopes**:
```php
public function scopePending($query)   // status='pending'
public function scopeCleared($query)   // status='cleared'
public function scopeActive($query)    // status!='delete'
```

**Methods**:
```php
public function isPending(): bool
public function allItemsApproved(): bool
```

### ReturnItem Model

**Location**: `app/Models/ReturnItem.php`

**Relationships**:
```php
public function return()                 // belongsTo(ReturnModel)
public function requisitionIssuedItem() // belongsTo(RequisitionIssuedItem)
public function approvedBy()            // belongsTo(User)
public function grnItem()               // hasOne(GrnItem)
public function scrapItem()             // hasOne(ScrapItem)
```

**Methods**:
```php
public function isPending(): bool     // approve_status='pending'
public function isApproved(): bool    // approve_status='approved'
public function isRejected(): bool    // approve_status='rejected'
public function isPartial(): bool     // approve_status='partial'
```

### Department/SubDepartment/Division Models

**Relationships**:
```php
// Department Model
public function subDepartments()  // belongsToMany(SubDepartment)
public function requisitions()    // hasMany(Requisition)

// SubDepartment Model
public function departments()     // belongsToMany(Department)
public function divisions()       // belongsToMany(Division)
public function requisitions()    // hasMany(Requisition)

// Division Model
public function subDepartments()  // belongsToMany(SubDepartment)
public function requisitions()    // hasMany(Requisition)
```

**Common Scope**:
```php
public function scopeActive($query) // status='active'
```

---

## 5. Controllers and Business Logic

### Requisitions

RequisitionController stores manually entered item codes, names, units, categories, locations, quantities, and specifications. Pending requisitions can be edited. The create form can explicitly flag lines for purchase order requests.

### Issuing

RequisitionApprovalController accepts approved, active, open requisitions. Each submitted location line includes the requisition item ID, location, quantity, unit price, and optional notes. A database transaction locks the requisition, groups all submitted lines by item, and rejects aggregate quantities above the remaining requested amount. Prices and totals are stored locally. Fully issued requisitions are cleared automatically.

### Returns

ReturnController creates returns against original issued items and checks ownership and returnable quantities. ReturnApprovalController records GRN and scrap quantities locally. Their sum must match the returned quantity. Rejections require an admin reason. Processing uses a transaction and locks the return. A processed return cannot create duplicate stock movements.

### Reports

Reports read local requisitions, issues, GRNs, scrap, and purchase order requests. Inventory movement opening figures represent recorded returns minus issues before the report period; they do not claim a physical warehouse stock balance.


## 6. Local Transactions

External connectors and GL account configuration have been removed. The removal migration deletes GL permissions, account records, and account columns from issues and GRNs. Previously cached catalogue records are retained in the local items table. Historical migrations remain to support existing databases and rollback structure.

## 7. Permission System

### Permission Modules

The application has 11 permission modules:

1. **dashboard** - Dashboard access
2. **users** - User management (CRUD + assign permissions)
3. **roles** - Role management (CRUD)
4. **permissions** - Permission management (CRUD)
5. **departments** - Department management (CRUD)
6. **sub-departments** - Sub-department management (CRUD)
7. **divisions** - Division management (CRUD)
8. **requisitions** - Requisition management (view, create, edit, delete, approve, issue)
9. **purchase-orders** - Purchase order management (view, clear)
10. **returns** - Return management (view, create, edit, delete, approve)
11. **reports** - Report access (view, export)

### Permission Structure

Each module has standard CRUD permissions plus custom ones:

**Standard**:
- `view-{module}`
- `create-{module}`
- `edit-{module}`
- `delete-{module}`

**Custom**:
- `assign-user-permissions` (users module)
- `approve-requisitions` (requisitions module)
- `issue-requisitions` (requisitions module)
- `approve-returns` (returns module)
- `clear-purchase-orders` (purchase-orders module)
- `export-reports` (reports module)

### Middleware

#### CheckPermission Middleware

**Location**: `app/Http/Middleware/CheckPermission.php`

```php
public function handle(Request $request, Closure $next, ...$permissions): Response
{
    if (!Auth::check()) {
        return redirect('login')->with('error', 'Please login to continue.');
    }

    $user = Auth::user();

    // Admin role bypasses all permission checks
    if ($user->hasRole('admin')) {
        return $next($request);
    }

    // Check if user has at least one of the required permissions
    foreach ($permissions as $permission) {
        if ($user->hasPermission($permission)) {
            return $next($request);
        }
    }

    abort(403, 'You do not have permission to access this resource. Please Contact IT Admin.');
}
```

**Usage in routes**:
```php
Route::middleware(['permission:view-users,create-users,edit-users,delete-users'])
    ->group(function () {
        Route::resource('users', UserController::class);
    });

Route::middleware(['permission:approve-requisitions'])
    ->post('requisitions/{id}/approve', [RequisitionApprovalController::class, 'approve']);
```

#### CheckRole Middleware

**Location**: `app/Http/Middleware/CheckRole.php`

```php
public function handle(Request $request, Closure $next, ...$roles): Response
{
    if (!Auth::check()) {
        return redirect('login');
    }

    $user = Auth::user();

    foreach ($roles as $role) {
        if ($user->hasRole($role)) {
            return $next($request);
        }
    }

    abort(403, 'Unauthorized action.');
}
```

**Usage in routes**:
```php
Route::middleware(['role:admin'])->prefix('admin')->group(function () {
    // All admin routes
});
```

### Dual Permission System

The application supports both:

1. **Role-based permissions** (via `permission_role` pivot)
2. **Direct user permissions** (via `permission_user` pivot)

**Permission Check Flow**:
```
User → getAllPermissions()
         ├── Role Permissions (from all assigned roles)
         └── Direct Permissions (user-specific overrides)
              └── Merge & Return Unique
```

**User Model Methods**:
```php
// Get all permissions from roles
public function getAllPermissions()
{
    // Get direct permissions
    $directPermissions = $this->permissions;

    // Get permissions from all roles
    $rolePermissions = collect();
    foreach ($this->roles as $role) {
        $rolePermissions = $rolePermissions->merge($role->permissions);
    }

    // Merge and return unique
    return $directPermissions->merge($rolePermissions)->unique('id');
}

// Check if user has permission
public function hasPermission($permission)
{
    return $this->getAllPermissions()->contains('name', $permission);
}

// Check if user has any of given permissions
public function hasAnyPermission($permissions)
{
    foreach ($permissions as $permission) {
        if ($this->hasPermission($permission)) {
            return true;
        }
    }
    return false;
}
```

### Default Roles

Seeded by `RolePermissionSeeder`:

#### Admin Role
- **Permissions**: ALL (43 permissions)
- **Access**: Full system access
- **Special**: Bypasses permission middleware
- **Default User**: admin@lanmic.com / password

#### Manager Role
- **Permissions**:
  - View dashboard
  - Department/Sub-dept/Division management
  - Approve/Issue requisitions
  - Approve returns
  - View/Clear purchase orders
  - View/Export all reports
- **Access**: Admin panel + approval workflows
- **Default User**: manager@lanmic.com / password

#### User Role
- **Permissions**:
  - View dashboard
  - Create/View own requisitions
  - Create/View own returns
  - View reports
- **Access**: User portal only
- **Default User**: user@lanmic.com / password

### Permission Assignment Workflow

1. **Admin creates user and assigns role**
   - Role permissions automatically assigned as direct permissions
   - Done via `UserController::autoAssignPermissionsFromRoles()`

2. **Admin can modify user permissions**
   - Route: `/admin/users/{user}/permissions`
   - Can add/remove permissions beyond role
   - Role permissions pre-ticked but editable
   - Changes saved to `permission_user` table

3. **Sidebar dynamic menu**
   - Each menu item checks user permissions
   - Hidden if user lacks required permission
   - Implemented in `resources/views/layouts/partials/sidebar.blade.php`

---

## 8. Complete Workflows

1. Create a requisition with manual item and location details.
2. An authorized approver reviews, edits, approves, or rejects it.
3. An authorized issuer enters quantities and unit prices, optionally splitting an item across locations.
4. A user creates a return against previously issued quantities.
5. An authorized processor divides the returned quantity into GRN and scrap, or rejects it with a reason.
6. Reports summarize locally recorded transactions.

## 9. API Endpoints

All internal API routes require authentication.

- GET /api/departments/{department}/sub-departments
- GET /api/sub-departments/{subDepartment}/divisions
- GET /api/catalog/locations
- GET /api/requisitions/{requisitionId}/issued-items

The raw external GET/POST proxy, item sync, GL account routes, and external stock availability endpoints have been removed.

## 10. Deployment Guide

Install PHP 8.2+, Composer, and Node.js. From the repository root:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File database/database.sqlite -ErrorAction SilentlyContinue
php artisan migrate --seed
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Open http://localhost:8000. Local demo login: admin@lanmic.com / password. Change demo passwords before deployment.

Set the production database, application URL, environment, and debug settings as appropriate. The web server document root must be public/. Keep .env, database files, dependencies, logs, and generated caches out of Git. Back up existing databases before applying the integration-removal migration because removed GL data cannot be recovered by rollback.

Run tests with php artisan test. Frontend compilation uses npm run build.

## Appendix A: Database Diagram

```
┌─────────────────────┐
│       users         │
├─────────────────────┤
│ id                  │◄────────┐
│ name                │         │
│ email               │         │
│ password            │         │
└─────────────────────┘         │
         △                      │
         │                      │
         │                      │
    ┌────┴─────┐                │
    │          │                │
┌───▼───┐  ┌───▼────┐           │
│ roles │  │permissions│         │
└───┬───┘  └───┬────┘           │
    │          │                │
    └────┬─────┘                │
         │                      │
┌────────▼──────────────────────┼────────────────┐
│           requisitions        │                │
├───────────────────────────────┼────────────────┤
│ id                            │                │
│ requisition_number            │                │
│ user_id (FK)──────────────────┘                │
│ department_id (FK)                             │
│ approve_status                                 │
│ clear_status                                   │
└────────┬──────────────────────────────────────┘
         │
    ┌────┴─────┬────────────────┬─────────────┐
    │          │                │             │
┌───▼────┐ ┌──▼────────┐ ┌─────▼─────┐ ┌────▼────┐
│requisition│requisition│purchase    │ │returns  │
│  items   │issued_items│order_items │ │         │
└──────────┘ └─────┬────┘ └──────────┘ └────┬────┘
                   │                        │
                   │                   ┌────┴────┐
                   │                   │return   │
                   │                   │ items   │
                   │                   └────┬────┘
                   │                        │
                   │                   ┌────┴────┬────────┐
                   │                   │         │        │
                   │                ┌──▼──┐  ┌──▼───┐    │
                   │                │ grn │  │scrap │    │
                   │                │items│  │items │    │
                   │                └─────┘  └──────┘    │
                   └─────────────────────────────────────┘
```

---

## Appendix B: Permission Matrix

| Permission                 | Admin | Manager | User |
|----------------------------|-------|---------|------|
| view-dashboard             | ✓     | ✓       | ✓    |
| view-users                 | ✓     | ✓       |      |
| create-users               | ✓     |         |      |
| edit-users                 | ✓     |         |      |
| delete-users               | ✓     |         |      |
| assign-user-permissions    | ✓     |         |      |
| view-roles                 | ✓     | ✓       |      |
| create-roles               | ✓     |         |      |
| edit-roles                 | ✓     |         |      |
| delete-roles               | ✓     |         |      |
| view-permissions           | ✓     | ✓       |      |
| create-permissions         | ✓     |         |      |
| edit-permissions           | ✓     |         |      |
| delete-permissions         | ✓     |         |      |
| view-departments           | ✓     | ✓       |      |
| create-departments         | ✓     | ✓       |      |
| edit-departments           | ✓     | ✓       |      |
| delete-departments         | ✓     | ✓       |      |
| view-sub-departments       | ✓     | ✓       |      |
| create-sub-departments     | ✓     | ✓       |      |
| edit-sub-departments       | ✓     | ✓       |      |
| delete-sub-departments     | ✓     | ✓       |      |
| view-divisions             | ✓     | ✓       |      |
| create-divisions           | ✓     | ✓       |      |
| edit-divisions             | ✓     | ✓       |      |
| delete-divisions           | ✓     | ✓       |      |
| view-requisitions          | ✓     | ✓       | ✓    |
| create-requisitions        | ✓     | ✓       | ✓    |
| edit-requisitions          | ✓     |         |      |
| delete-requisitions        | ✓     |         |      |
| approve-requisitions       | ✓     | ✓       |      |
| issue-requisitions         | ✓     | ✓       |      |
| view-purchase-orders       | ✓     | ✓       |      |
| clear-purchase-orders      | ✓     | ✓       |      |
| view-returns               | ✓     | ✓       | ✓    |
| create-returns             | ✓     | ✓       | ✓    |
| edit-returns               | ✓     |         |      |
| delete-returns             | ✓     |         |      |
| approve-returns            | ✓     | ✓       |      |
| view-reports               | ✓     | ✓       | ✓    |
| export-reports             | ✓     | ✓       |      |
| view-settings              | ✓     |         |      |
| edit-settings              | ✓     |         |      |

---

## Appendix C: File Locations Reference

### Controllers
- User Requisitions: `app/Http/Controllers/RequisitionController.php`
- User Returns: `app/Http/Controllers/ReturnController.php`
- Admin Requisitions: `app/Http/Controllers/Admin/RequisitionApprovalController.php`
- Admin Returns: `app/Http/Controllers/Admin/ReturnApprovalController.php`
- Admin POs: `app/Http/Controllers/Admin/PurchaseOrderController.php`
- Reports: `app/Http/Controllers/Admin/ReportController.php`
- Users/Roles/Permissions: `app/Http/Controllers/Admin/UserController.php` (etc.)

### Models
- `app/Models/User.php`
- `app/Models/Requisition.php`
- `app/Models/RequisitionItem.php`
- `app/Models/RequisitionIssuedItem.php`
- `app/Models/PurchaseOrderItem.php`
- `app/Models/ReturnModel.php`
- `app/Models/ReturnItem.php`
- `app/Models/GrnItem.php`
- `app/Models/ScrapItem.php`

### Services
- Availability: `app/Services/ItemAvailabilityService.php`

### Middleware
- `app/Http/Middleware/CheckRole.php`
- `app/Http/Middleware/CheckPermission.php`

### Views
- User Portal: `resources/views/requisitions/`, `resources/views/returns/`
- Admin Panel: `resources/views/admin/requisitions/`, `resources/views/admin/returns/`, etc.
- Layouts: `resources/views/layouts/`
- Components: `resources/views/components/`

### Migrations
- All in: `database/migrations/`
- Key migrations:
  - `*_create_users_table.php`
  - `*_create_roles_table.php`
  - `*_create_permissions_table.php`
  - `*_create_requisitions_table.php`
  - `*_create_return_items_table.php`
  - etc.

### Configuration
- Database: `config/database.php`
- Application: `config/app.php`

### Routes
- All routes: `routes/web.php`
- API routes: Included in `routes/web.php` under `/api` prefix

---

**End of Technical Documentation**

For user-facing instructions, refer to the USER_GUIDE.md document.

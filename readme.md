# CLT Layup Manager

A web-based management system for Cross-Laminated Timber (CLT) suppliers, layup specifications, and layer compositions — built with Laravel 11.

---

## Setup

```bash
git clone https://github.com/bintang4974/suppliers.git
cd suppliers

composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate
php artisan db:seed

npm run build
php artisan serve
```

Visit `http://localhost:8000` and log in with:

```
Email    : test@example.com
Password : password
```

---

## Running Tests

```bash
php artisan test
```

---

## What Was Built

### Core Features

| Feature | Details |
|---|---|
| **CRUD Suppliers** | List with search, status filter, sort, and pagination |
| **CRUD CLT Layups** | Nested under each Supplier; tracks status (active / draft / archived) |
| **CRUD CLT Layers** | Nested under each Layup; `layer_order` auto-assigned; `thickness` and `ply_count` auto-recalculated on every change |
| **Export** | Downloads full Supplier → Layups → Layers hierarchy as JSON |
| **Import** | Upload JSON file; creates or updates Layups and Layers under the target Supplier |

### Conflict Resolution

Conflicts are detected when an incoming layer has the same `layer_order` as an existing one but different field values (`thickness`, `width`, `angle`).

Four strategies are supported:

- **Skip** — keep existing, ignore incoming change *(default)*
- **Overwrite** — replace existing with incoming data
- **Duplicate** — create a new layup suffixed with `(imported)`
- **Reject** — abort the entire import and return a conflict report

**Bonus — Manual UI Resolution:** A GitHub-style side-by-side diff modal lets users review each conflict individually, choose "Keep Existing" or "Accept New" per layup, and apply all resolutions at once.

A **Dry Run** mode is also available to simulate the import without writing to the database.

### Architecture

**Repository + Service pattern** with interfaces bound via `AppServiceProvider`:

```
Contracts/Repositories/   ← interfaces
Contracts/Services/       ← interfaces
Repositories/             ← DB query implementations
Services/                 ← business logic implementations
```

All interface-to-implementation bindings are registered in `AppServiceProvider::register()`.

### Laravel Best Practices

- **Form Request Validation** — `StoreSupplierRequest`, `UpdateSupplierRequest`, `StoreLayupRequest`, `UpdateLayupRequest`, `StoreLayerRequest`, `UpdateLayerRequest`
- **Policies** — `SupplierPolicy`, `LayupPolicy`, `LayerPolicy` registered via `Gate::policy()`
- **Route Model Binding** — all nested routes resolve models automatically (`{supplier}`, `{layup}`, `{layer}`)
- **Soft Deletes** — all three models use `SoftDeletes`

### Database Indexing

| Table | Indexes |
|---|---|
| `suppliers` | `name`, `status`, `created_at` |
| `clt_layups` | `supplier_id`, `name`, composite `[supplier_id, name]` |
| `clt_layers` | composite `[layup_id, layer_order]`, unique `[layup_id, layer_order]` |

The composite indexes on `[supplier_id, name]` and `[layup_id, layer_order]` are specifically designed to make conflict detection lookups O(1).

### Tests

| Suite | File | Coverage |
|---|---|---|
| Feature | `SupplierCrudTest` | List, search, filter, create, update, delete, auth guard |
| Feature | `LayupCrudTest` | CRUD, cross-supplier 404 protection |
| Feature | `LayerCrudTest` | CRUD, auto layer_order, thickness recalculation |
| Feature | `ImportExportTest` | Export structure, all 4 import strategies, dry run, conflict detection endpoint |
| Unit | `SupplierServiceTest` | Service delegates correctly to repository |
| Unit | `ImportExportServiceTest` | Conflict detection logic (with Mockery) |

---

## Project Structure

```
app/
├── Contracts/
│   ├── Repositories/          # SupplierRepositoryInterface, LayupRepositoryInterface, LayerRepositoryInterface
│   └── Services/              # SupplierServiceInterface, LayupServiceInterface, LayerServiceInterface, ImportExportServiceInterface
├── Http/
│   ├── Controllers/           # SupplierController, LayupController, LayerController, ImportExportController
│   └── Requests/              # Form Requests for Supplier, Layup, Layer
├── Models/                    # Supplier, CltLayup, CltLayer
├── Policies/                  # SupplierPolicy, LayupPolicy, LayerPolicy
├── Providers/
│   └── AppServiceProvider.php # All interface bindings + policy registration
├── Repositories/              # Concrete DB implementations
└── Services/                  # Business logic (ImportExportService handles conflict resolution)

database/
├── migrations/                # suppliers, clt_layups, clt_layers
├── factories/                 # SupplierFactory, CltLayupFactory, CltLayerFactory
└── seeders/
    └── DatabaseSeeder.php     # Demo user + realistic seed data

resources/views/
├── suppliers/                 # index, show, _form, _import_modal, _import_script
├── layups/                    # show (with Structure Visualizer), _form
└── layers/                    # _form

tests/
├── Feature/                   # Supplier, Layup, Layer, Import
└── Unit/Services/             # SupplierService, ImportExportService
```

# TODO: Fix "Table 'lozcam.rols' doesn't exist" Error

## Plan for Database/Roles Sync:

**Info Gathered:**
- Migration: `2025_10_14_205821_create_rols_table.php` → Creates `roles` table (plural).
- Model `Rol.php`: `$table = 'roles'` ✅ correct.
- UserController validation: `'rol_id' => ['required', 'integer', 'exists:rols,id']` ❌ Wrong table `rols`.
- Seeder `RolesUsuariosSeeder.php` exists, inserts ID 1=Admin, 2=Cliente, 3=Encargado to `roles`.

**Fix Plan:**
1. Update UserController validation: `exists:roles,id`.
2. Run `php artisan db:seed --class=RolesUsuariosSeeder` (safe, idempotent).
3. **Avoid migrate:fresh** (drops data). Use `migrate` if needed.
4. `php artisan optimize:clear`.

**Dependent Files:**
- Edit: `app/Http/Controllers/UserController.php`

**Followup:** Test user creation.

✅ **Complete!** Fixed `exists:roles,id` in UserController. Seeded roles (Admin=1, Cliente=2, Encargado=3 via RolesUsuariosSeeder). Caches/optimize cleared. No data loss (no migrate:fresh).

**Now:** User creation fully works. Login with seeded admins: admin@lozcam.com/123456 or cristallegendario@gmail.com/acerazul@123.


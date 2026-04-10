# TODO: MySQL to Supabase Migration

- [x] Create .env with Supabase config
- [x] Create .env.example with examples
- [x] Update config/database.php sslmode
- [ ] User: Replace [PONER_PASSWORD_DE_SUPABASE_AQUI] in .env with actual password
- [ ] Run `php artisan config:clear && php artisan config:cache`
- [ ] Test `php artisan migrate` (use --force for remote DB if needed)


Baca AGENTS.md. Simpan prompt ini ke docs/prompts/deploy-1.md.
Di bootstrap/app.php, di dalam withMiddleware, tambahkan
$middleware->trustProxies(at: '*'); tanpa mengubah yang lain.
Periksa Dockerfile.vercel, Caddyfile, vercel.json, dan .dockerignore
terhadap proyek ini. Jalankan php artisan test dan npm run build.

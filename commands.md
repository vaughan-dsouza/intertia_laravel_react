first we installed larevel 
composer create-projedct laravel/laravel inertia-laravel-react
npm i react react-dom
npm install --save-dev @vitejs/plugin-react
composer require inertiajs/inertia-laravel
php artisan inertia:middleware
npm install @inertiajs/react

start commands: 
php artisan serve 
npm run dev 

npm install -D tailwindcss

php artisan make:model Post -a
php artisan migrate
php artisan route:list
php artisan db:seed
composer require tightenco/ziggy

curl -X GET "http://127.0.0.1:8000/api/user" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <insert token here>"
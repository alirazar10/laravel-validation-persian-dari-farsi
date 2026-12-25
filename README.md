# laravel-validation-persian-dari-farsi
Persian (Dari دری, Farsi فارسی) laravel validation 



### Prerequisites

Laravel [10](https://laravel.com/docs/10.x), [11](https://laravel.com/docs/11.x), [12](https://laravel.com/docs/12.x), [13](https://laravel.com/docs/13.x) :)

Using Laravel 7, 8 or 9? Use [this older version](https://github.com/alirazar10/laravel-validation-persian-dari-farsi/tree/a2ec090f7439857211470d82b58313a623f55a86) instead. The `password` validation messages changed format in Laravel 10.

### Installing

clone or download zip.

Copy the `fa` folder and `fa.json` into the `lang` directory of your project
```
cd {your-laravel-project-directory}/lang
```
If your project has no `lang` directory, create it first
```
php artisan lang:publish
```

Then set the locale in your `.env` file (Laravel 11 and newer)
```
APP_LOCALE=fa
```
In Laravel 10 set `'locale' => 'fa'` in `config/app.php`

That's all :)

## Contributing

thank you for helping us to improve this repository.
any pull request to `Main` repo will be accepted

## Authors

* **Ali Reza R** - *Initial work* - [alirazar10](https://github.com/alirazar10)

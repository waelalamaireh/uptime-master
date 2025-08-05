## About UpTime Application
UpTime is a web application for monitoring websites performance and SSL certificates. It will notify user when the site is down (and when it comes back up). Also, It will notify user a few days before an SSL certificate on one of the sites expires.
This application includes:
1. PHP 7.4
2. Laravel 8
3. Vuejs
4. Tailwindcss
5. Docker [for development purposes]

## Running the application
1. `docker-compose up -d --build`
2. `docker-compose run --rm composer install`
3. `cp .env.example` and edit configuration database configuration as follows 
```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laraveldb
DB_USERNAME=laravel
DB_PASSWORD=secret
```
4. `docker-compose run --rm artisan key:generate`
5. `npm run install`
6. npm
```sh
npm run production // for production
npm run watch // for development or you can use npm run development
```

## Running The Scheduler
To check the certificates of websites, you have to run the scheduled tasks on the server as cron job. You need to add a single cron configuration entry to your server that runs the `schedule:run` command every minute.
```sh
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```
For more information: https://laravel.com/docs/8.x/scheduling#running-the-scheduler

## Running The Queue Worker
To notify a user about the site's status or certificate's expiration, you have to run the following command:
```sh
php artisan queue:work
```

Note that once that command has started, it will continue to run until it is manually stopped or you close your terminal.
For more information: https://laravel.com/docs/8.x/queues#running-the-queue-worker



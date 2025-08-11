Procedure for the system

Install the sdk provided
open the sdk, click on sdk and install

Install the driver provided

Create a database called fingerprint on mysql

navigate to biometric_system using cd biometric_system

run migrations: php artisan migrate

Start the server with php artisan serve

run a fingerprint test by visiting http://127.0.0.1:8000/testfinger

visit site at http://127.0.0.1:8000/
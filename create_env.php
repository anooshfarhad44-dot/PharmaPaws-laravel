<?php

$envContent = [
    'APP_NAME=PharmaPaws',
    'APP_ENV=local',
    'APP_KEY=base64:ftsy2ZkVxTqJBe56oJrlEppXwQrjjzNwx5QK1CjP+vc=',
    'APP_DEBUG=true',
    'APP_URL=http://localhost',
    '',
    'DB_CONNECTION=mysql',
    'DB_HOST=127.0.0.1',
    'DB_PORT=3306',
    'DB_DATABASE=pharmapaws',
    'DB_USERNAME=root',
    'DB_PASSWORD=',
    '',
    'MAIL_MAILER=smtp',
    'MAIL_HOST=smtp.gmail.com',
    'MAIL_PORT=587',
    'MAIL_USERNAME=anooshdev25@gmail.com',
    'MAIL_PASSWORD=xdseupwnjggaduiz',
    'MAIL_ENCRYPTION=tls',
    'MAIL_FROM_ADDRESS=anooshdev25@gmail.com',
    'MAIL_FROM_NAME=PharmaPaws'
];

file_put_contents('.env', implode("\n", $envContent));

echo ".env file created successfully!\n";

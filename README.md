Salesforce Validation Rule Manager:

A Laravel application that connects with Salesforce and allows users to view and enable/disable Account Validation Rules through a simple web interface.

Features:-

Connects Laravel with Salesforce using OAuth 2.0
Fetches all Validation Rules for the Account object
Enable or disable validation rules from the UI
Uses Salesforce Tooling API
Clean Controller-Service architecture
Tested successfully with Salesforce

Tech Stack:-

Laravel
PHP
Salesforce REST API
Salesforce Tooling API
OAuth 2.0
Blade Templates

Project Structure:-

app/
├── Http/Controllers/
│ ├── SalesforceAuthController.php
│ └── ValidationRuleController.php
├── Services/
│ └── ValidationRuleService.php

resources/views/
└── validation-rules.blade.php

routes/
└── web.php

How It Works:-

User logs into Salesforce.
Laravel authenticates using OAuth 2.0.
The application retrieves all Account Validation Rules using the Salesforce Tooling API.
Users can enable or disable any validation rule from the web interface.
The updated status is reflected in Salesforce.


Installation:-

git clone <https://github.com/aishap21/SF-ValidationRule-Manager.git>

cd salesforce-validation-rule-manager

composer install

cp .env.example .env

php artisan key:generate

php artisan serve

Configure your Salesforce credentials in the .env file before running the application.

Learning Outcome:-

This project helped me understand:
Salesforce OAuth Authentication
Salesforce Tooling API
Laravel Service Layer Architecture
REST API Integration
Validation Rule Management using Salesforce APIs
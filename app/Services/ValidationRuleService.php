<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ValidationRuleService
{
    protected function client()
    {
        return Http::withToken(Session::get('sf_access_token'))
            ->baseUrl(Session::get('sf_instance_url'));
    }

    public function getAccountValidationRules()
    {
        $query = "SELECT Id, ValidationName, Active, ErrorMessage FROM ValidationRule WHERE EntityDefinition.QualifiedApiName = 'Account'";

        $response = $this->client()->get('/services/data/v60.0/tooling/query', [
            'q' => $query
        ]);

        return $response->json()['records'] ?? [];
    }

    public function toggleRule(string $id, bool $active)
{
    
    $current = $this->client()->get("/services/data/v60.0/tooling/sobjects/ValidationRule/{$id}");
    $metadata = $current->json()['Metadata'];

    
    $metadata['active'] = $active;

    
    $response = $this->client()->patch("/services/data/v60.0/tooling/sobjects/ValidationRule/{$id}", [
        'Metadata' => $metadata,
    ]);

    return $response->status();
}



    
}

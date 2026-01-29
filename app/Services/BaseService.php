<?php

namespace App\Services;

use App\Core\Database;

/**
 * Base Service
 * Business logic, validation, transaction handling
 */
abstract class BaseService
{
    protected array $errors = [];

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    protected function addError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }

    protected function clearErrors(): void
    {
        $this->errors = [];
    }

    protected function validate(array $data, array $rules): bool
    {
        $this->clearErrors();
        
        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? null;
            $fieldRules = is_array($ruleSet) ? $ruleSet : explode('|', $ruleSet);
            
            foreach ($fieldRules as $rule) {
                if (!$this->applyRule($field, $value, $rule, $data)) {
                    break; // Stop on first error for this field
                }
            }
        }
        
        return !$this->hasErrors();
    }

    private function applyRule(string $field, $value, string $rule, array $data): bool
    {
        $parts = explode(':', $rule);
        $ruleName = $parts[0];
        $ruleParam = $parts[1] ?? null;
        
        switch ($ruleName) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    $this->addError($field, ucfirst($field) . ' is required');
                    return false;
                }
                break;
                
            case 'email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, 'Invalid email format');
                    return false;
                }
                break;
                
            case 'min':
                if (!empty($value) && strlen($value) < (int)$ruleParam) {
                    $this->addError($field, ucfirst($field) . " must be at least {$ruleParam} characters");
                    return false;
                }
                break;
                
            case 'max':
                if (!empty($value) && strlen($value) > (int)$ruleParam) {
                    $this->addError($field, ucfirst($field) . " must not exceed {$ruleParam} characters");
                    return false;
                }
                break;
                
            case 'numeric':
                if (!empty($value) && !is_numeric($value)) {
                    $this->addError($field, ucfirst($field) . ' must be numeric');
                    return false;
                }
                break;
                
            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if ($value !== ($data[$confirmField] ?? null)) {
                    $this->addError($field, ucfirst($field) . ' confirmation does not match');
                    return false;
                }
                break;
        }
        
        return true;
    }

    protected function transaction(callable $callback)
    {
        Database::beginTransaction();
        
        try {
            $result = $callback();
            Database::commit();
            return $result;
        } catch (\Exception $e) {
            Database::rollback();
            throw $e;
        }
    }
}

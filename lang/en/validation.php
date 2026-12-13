
<?php

return [

    'required' => 'The :attribute field is required.',
    'string' => 'The :attribute must be a string.',
    'email' => 'Please enter a valid email address.',
    'unique' => 'This :attribute has already been taken.',
    'min' => [
        'numeric' => 'The :attribute must be at least :min.',
        'file' => 'The :attribute must be at least :min KB.',
        'string' => 'The :attribute must be at least :min characters.',
        'array' => 'The :attribute must have at least :min items.',
    ],
    'max' => [
        'numeric' => 'The :attribute may not be greater than :max.',
        'file' => 'The :attribute may not be greater than :max KB.',
        'string' => 'The :attribute may not be greater than :max characters.',
        'array' => 'The :attribute may not have more than :max items.',
    ],
    'confirmed' => 'The :attribute confirmation does not match.',
    'boolean' => 'The :attribute field must be true or false.',
    'date' => 'Please enter a valid date.',
    'date_format' => 'The :attribute does not match the format :format.',
    'numeric' => 'The :attribute must be a number.',
    'integer' => 'The :attribute must be an integer.',
    'in' => 'The selected :attribute is invalid.',
    'exists' => 'The selected :attribute is invalid.',
    'after' => 'The :attribute must be a date after :date.',
    'before' => 'The :attribute must be a date before :date.',
    'required_if' => 'The :attribute field is required when :other is :value.',
    'same' => 'The :attribute and :other must match.',
    'different' => 'The :attribute and :other must be different.',
    'url' => 'The :attribute must be a valid URL.',
    'regex' => 'The :attribute format is invalid.',

    'attributes' => [
        'name' => 'name',
        'email' => 'email address',
        'password' => 'password',
        'password_confirmation' => 'password confirmation',
        'work_date' => 'work date',
        'start_time' => 'start time',
        'end_time' => 'end time',
        'hourly_wage' => 'hourly wage',
        'title' => 'task title',
        'description' => 'description',
        'deadline' => 'deadline',
        'status' => 'status',
    ],

];

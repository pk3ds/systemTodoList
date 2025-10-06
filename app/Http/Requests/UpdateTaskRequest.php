<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:planned,on_hold,ongoing,done'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'due_date' => ['nullable', 'date'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Ensure user owns the project if project_id is set
            if ($this->project_id) {
                $project = \App\Models\Project::find($this->project_id);
                if ($project && $project->user_id !== Auth::id()) {
                    $validator->errors()->add('project_id', 'Invalid project selected.');
                }
            }
        });
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class GroupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Разрешаем выполнение запроса только для администраторов
        return Auth::user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'group_name' => 'required|string|max:255',
            'course_number' => 'required|integer|min:1|max:5',
            'after_9th_grade' => 'required|boolean',
            'subjects' => 'required|json',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'group_name.required' => 'Поле "Название группы" обязательно для заполнения.',
            'group_name.max' => 'Название группы не должно превышать 255 символов.',
            'course_number.required' => 'Поле "Номер курса" обязательно для заполнения.',
            'course_number.integer' => 'Номер курса должен быть целым числом.',
            'course_number.min' => 'Номер курса должен быть не менее 1.',
            'course_number.max' => 'Номер курса должен быть не более 5.',
            'after_9th_grade.required' => 'Поле "После 9 класса" обязательно для заполнения.',
            'after_9th_grade.boolean' => 'Поле "После 9 класса" должно быть true или false.',
            'subjects.required' => 'Поле "Предметы" обязательно для заполнения.',
            'subjects.json' => 'Поле "Предметы" должно быть в формате JSON.',
        ];
    }
}

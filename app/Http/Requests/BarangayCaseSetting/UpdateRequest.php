<?php

namespace App\Http\Requests\BarangayCaseSetting;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'case_prefix' => ['required', 'string', 'max:10'],
            'header_border' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            "punong_barangay_name" => ['nullable', 'string', 'max:255'],
            "punong_barangay_position" => ['required_with:punong_barangay_name', 'string', 'max:255'],
            "barangay_secretary_name" => ['nullable', 'string', 'max:255'],
            "barangay_secretary_position" => ['required_with:barangay_secretary_name', 'string', 'max:255'],
            "lupon_chairman_name" => ['nullable', 'string', 'max:255'],
            "lupon_chairman_position" => ['required_with:lupon_chairman_name', 'string', 'max:255'],
            "lupon_secretary_name" => ['nullable', 'string', 'max:255'],
            "lupon_secretary_position" => ['required_with:lupon_secretary_position', 'string', 'max:255'],
            "pangkat_chairman_name" => ['nullable', 'string', 'max:255'],
            "pangkat_chairman_position" => ['required_with:pangkat_chairman_name', 'string', 'max:255'],
            "pangkat_secretary_name" => ['nullable', 'string', 'max:255'],
            "pangkat_secretary_position" => ['required_with:pangkat_secretary_name', 'string', 'max:255'],
            "pangkat_member_name" => ['nullable', 'string', 'max:255'],
            "pangkat_member_position" => ['required_with:pangkat_member_name', 'string', 'max:255'],
            "warrant_officer_name" => ['nullable', 'string', 'max:255'],
            "warrant_officer_position" => ['required_with:warrant_officer_name', 'string', 'max:255'],

            // JSON fields
            // mediator docs
            "mediator_documents" => ['nullable', 'array'],
            "mediator_documents.*.name" => ['required_with:mediator_documents', 'string', 'max:255'],
            "mediator_documents.*.keyword" => ['required_with:mediator_documents', 'string', 'max:255'],
            "mediator_documents.*.path" => ['required_with:mediator_documents', 'string', 'max:255'],

            // mediator view
            "mediator_documents.*.view" => ['required_with:mediator_documents', 'string', 'max:255'],
            "mediator_documents.*.view.index" => ['required_with:mediator_documents.*.view', 'string', 'max:255'],
            "mediator_documents.*.view.header" => ['required_with:mediator_documents.*.view', 'string', 'max:255'],
            "mediator_documents.*.view.content" => ['required_with:mediator_documents.*.view', 'string', 'max:255'],
            "mediator_documents.*.view.footer" => ['required_with:mediator_documents.*.view', 'string', 'max:255'],

            // mediator header
            "mediator_documents.*.header" => ['required_with:mediator_documents', 'string', 'max:255'],
            "mediator_documents.*.header.title" => ['required_with:mediator_documents.*.header', 'string', 'max:255'],
            "mediator_documents.*.header.border" => ['nullable', 'string', 'max:255'],

            // mediator content
            "mediator_documents.*.content" => ['required_with:mediator_documents', 'string', 'max:255'],
            "mediator_documents.*.content.title" => ['required_with:mediator_documents.*.content', 'string', 'max:255'],
            "mediator_documents.*.content.subtitle" => ['required_with:mediator_documents.*.content', 'string', 'max:255'],

            // mediator approval
            "mediator_documents.*.approval" => ['required_with:mediator_documents', 'string', 'max:255'],

            // mediator approval left
            "mediator_documents.*.left" => ['required_with:mediator_documents.*.approval', 'string', 'max:255'],
            "mediator_documents.*.left.label" => ['nullable', 'string', 'max:255'],
            "mediator_documents.*.left.name" => ['nullable', 'string', 'max:255'],
            "mediator_documents.*.left.position" => ['required_with:mediator_documents.*.left.name', 'string', 'max:255'],

            // mediator approval right
            "mediator_documents.*.right" => ['required_with:mediator_documents.*.approval', 'string', 'max:255'],
            "mediator_documents.*.right.label" => ['nullable', 'string', 'max:255'],
            "mediator_documents.*.right.name" => ['nullable', 'string', 'max:255'],
            "mediator_documents.*.right.position" => ['required_with:mediator_documents.*.right.name', 'string', 'max:255'],


            // conciliator docs
            "conciliator_documents" => ['nullable', 'array'],
            "conciliator_documents.*.name" => ['required_with:conciliator_documents', 'string', 'max:255'],
            "conciliator_documents.*.keyword" => ['required_with:conciliator_documents', 'string', 'max:255'],
            "conciliator_documents.*.path" => ['required_with:conciliator_documents', 'string', 'max:255'],

            // conciliator view
            "conciliator_documents.*.view" => ['required_with:conciliator_documents', 'string', 'max:255'],
            "conciliator_documents.*.view.index" => ['required_with:conciliator_documents.*.view', 'string', 'max:255'],
            "conciliator_documents.*.view.header" => ['required_with:conciliator_documents.*.view', 'string', 'max:255'],
            "conciliator_documents.*.view.content" => ['required_with:conciliator_documents.*.view', 'string', 'max:255'],
            "conciliator_documents.*.view.footer" => ['required_with:conciliator_documents.*.view', 'string', 'max:255'],

            // conciliator header
            "conciliator_documents.*.header" => ['required_with:conciliator_documents', 'string', 'max:255'],
            "conciliator_documents.*.header.title" => ['required_with:conciliator_documents.*.header', 'string', 'max:255'],
            "conciliator_documents.*.header.border" => ['nullable', 'string', 'max:255'],

            // conciliator content
            "conciliator_documents.*.content" => ['required_with:conciliator_documents', 'string', 'max:255'],
            "conciliator_documents.*.content.title" => ['required_with:conciliator_documents.*.content', 'string', 'max:255'],
            "conciliator_documents.*.content.subtitle" => ['required_with:conciliator_documents.*.content', 'string', 'max:255'],

            // conciliator approval
            "conciliator_documents.*.approval" => ['required_with:conciliator_documents', 'string', 'max:255'],

            // conciliator approval left
            "conciliator_documents.*.left" => ['required_with:conciliator_documents.*.approval', 'string', 'max:255'],
            "conciliator_documents.*.left.label" => ['nullable', 'string', 'max:255'],
            "conciliator_documents.*.left.name" => ['nullable', 'string', 'max:255'],
            "conciliator_documents.*.left.position" => ['required_with:conciliator_documents.*.left.name', 'string', 'max:255'],

            // conciliator approval right
            "conciliator_documents.*.right" => ['required_with:conciliator_documents.*.approval', 'string', 'max:255'],
            "conciliator_documents.*.right.label" => ['nullable', 'string', 'max:255'],
            "conciliator_documents.*.right.name" => ['nullable', 'string', 'max:255'],
            "conciliator_documents.*.right.position" => ['required_with:conciliator_documents.*.right.name', 'string', 'max:255'],

            // cba docs
            "cba_documents" => ['nullable', 'array'],
            "cba_documents.*.name" => ['required_with:cba_documents', 'string', 'max:255'],
            "cba_documents.*.keyword" => ['required_with:cba_documents', 'string', 'max:255'],
            "cba_documents.*.path" => ['required_with:cba_documents', 'string', 'max:255'],

            // cba view
            "cba_documents.*.view" => ['required_with:cba_documents', 'string', 'max:255'],
            "cba_documents.*.view.index" => ['required_with:cba_documents.*.view', 'string', 'max:255'],
            "cba_documents.*.view.header" => ['required_with:cba_documents.*.view', 'string', 'max:255'],
            "cba_documents.*.view.content" => ['required_with:cba_documents.*.view', 'string', 'max:255'],
            "cba_documents.*.view.footer" => ['required_with:cba_documents.*.view', 'string', 'max:255'],

            // cba header
            "cba_documents.*.header" => ['required_with:cba_documents', 'string', 'max:255'],
            "cba_documents.*.header.title" => ['required_with:cba_documents.*.header', 'string', 'max:255'],
            "cba_documents.*.header.border" => ['nullable', 'string', 'max:255'],

            // cba content
            "cba_documents.*.content" => ['required_with:cba_documents', 'string', 'max:255'],
            "cba_documents.*.content.title" => ['required_with:cba_documents.*.content', 'string', 'max:255'],
            "cba_documents.*.content.subtitle" => ['required_with:cba_documents.*.content', 'string', 'max:255'],

            // cba approval
            "cba_documents.*.approval" => ['required_with:cba_documents', 'string', 'max:255'],

            // cba approval left
            "cba_documents.*.left" => ['required_with:cba_documents.*.approval', 'string', 'max:255'],
            "cba_documents.*.left.label" => ['nullable', 'string', 'max:255'],
            "cba_documents.*.left.name" => ['nullable', 'string', 'max:255'],
            "cba_documents.*.left.position" => ['required_with:cba_documents.*.left.name', 'string', 'max:255'],

            // cba approval right
            "cba_documents.*.right" => ['required_with:cba_documents.*.approval', 'string', 'max:255'],
            "cba_documents.*.right.label" => ['nullable', 'string', 'max:255'],
            "cba_documents.*.right.name" => ['nullable', 'string', 'max:255'],
            "cba_documents.*.right.position" => ['required_with:cba_documents.*.right.name', 'string', 'max:255'],

            // report docs
            "report_documents" => ['nullable', 'array'],
            "report_documents.*.name" => ['required_with:report_documents', 'string', 'max:255'],
            "report_documents.*.keyword" => ['required_with:report_documents', 'string', 'max:255'],
            "report_documents.*.path" => ['required_with:report_documents', 'string', 'max:255'],

            // report view
            "report_documents.*.view" => ['required_with:report_documents', 'string', 'max:255'],
            "report_documents.*.view.index" => ['required_with:report_documents.*.view', 'string', 'max:255'],
            "report_documents.*.view.header" => ['required_with:report_documents.*.view', 'string', 'max:255'],
            "report_documents.*.view.content" => ['required_with:report_documents.*.view', 'string', 'max:255'],
            "report_documents.*.view.footer" => ['required_with:report_documents.*.view', 'string', 'max:255'],

            // report header
            "report_documents.*.header" => ['required_with:report_documents', 'string', 'max:255'],
            "report_documents.*.header.title" => ['required_with:report_documents.*.header', 'string', 'max:255'],
            "report_documents.*.header.border" => ['nullable', 'string', 'max:255'],

            // report content
            "report_documents.*.content" => ['required_with:report_documents', 'string', 'max:255'],
            "report_documents.*.content.title" => ['required_with:report_documents.*.content', 'string', 'max:255'],
            "report_documents.*.content.subtitle" => ['required_with:report_documents.*.content', 'string', 'max:255'],

            // report approval
            "report_documents.*.approval" => ['required_with:report_documents', 'string', 'max:255'],

            // report approval left
            "report_documents.*.left" => ['required_with:report_documents.*.approval', 'string', 'max:255'],
            "report_documents.*.left.label" => ['nullable', 'string', 'max:255'],
            "report_documents.*.left.name" => ['nullable', 'string', 'max:255'],
            "report_documents.*.left.position" => ['required_with:report_documents.*.left.name', 'string', 'max:255'],

            // report approval right
            "report_documents.*.right" => ['required_with:report_documents.*.approval', 'string', 'max:255'],
            "report_documents.*.right.label" => ['nullable', 'string', 'max:255'],
            "report_documents.*.right.name" => ['nullable', 'string', 'max:255'],
            "report_documents.*.right.position" => ['required_with:report_documents.*.right.name', 'string', 'max:255'],
        ];
    }
}

@extends('admin.layouts.app')

@section('title', $title ?? 'Module')
@section('breadcrumb', $title ?? 'Module')

@section('content')
 <x-admin-empty-state
 :title="'No ' . ($title ?? 'items') . ' yet'"
 :description="'This module will be available in a future update.'"
 />
@endsection

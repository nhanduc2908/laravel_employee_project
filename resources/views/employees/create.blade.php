@extends('layouts.master')

@section('title', 'Thêm nhân viên')

@section('content')
<form method="POST" action="{{ route('employees.store') }}">
    @csrf
    <input name="name" placeholder="Tên">
    <input name="email" placeholder="Email">
    <button type="submit">Save</button>
</form>
@endsection

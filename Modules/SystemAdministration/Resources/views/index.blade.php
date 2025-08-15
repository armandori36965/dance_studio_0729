@extends('systemadministration::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('systemadministration.name') !!}</p>
@endsection

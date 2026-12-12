@extends('layouts.app')

@section('title', 'Detail Project: ' . $project->title)

@section('content')
@include('portofolio.project')
@endsection

@extends('frontpage.layout')

@section('content')

@include('frontpage.sections.hero')

@include('frontpage.sections.fitur')

@if($fp?->show_program_section && $programs->count())
@include('frontpage.sections.program')
@endif

@if($fp?->show_unit_section && $units->count())
@include('frontpage.sections.unit')
@endif

@if($fp?->show_video_section && $fp?->video_url)
@include('frontpage.sections.video')
@endif

@if($fp?->show_gallery_section && $galleries->count())
@include('frontpage.sections.galeri')
@endif

@include('frontpage.sections.berita')

@if($announcements->count())
@include('frontpage.sections.pengumuman')
@endif

@if($fp?->show_testimoni_section && $testis->count())
@include('frontpage.sections.testimoni')
@endif

@if($fp?->show_app_section)
@include('frontpage.sections.aplikasi')
@endif

@include('frontpage.sections.kontak')

@endsection
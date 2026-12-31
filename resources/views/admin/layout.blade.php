@extends('layouts.app')
@section('content')<section><nav class="tabs">
<a href="/admin">ড্যাশবোর্ড</a><a href="/admin/clients">ক্লায়েন্ট</a><a href="/admin/licenses">লাইসেন্স</a>
<a href="/admin/invoices">ইনভয়েস</a><a href="/admin/leads">লিড</a></nav>@yield('admin')</section>@endsection

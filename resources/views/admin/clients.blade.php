@extends('admin.layout')
@section('admin')<h1>ক্লায়েন্ট</h1>
<form method="post" action="/admin/clients" class="form grid-form">@csrf
<label>দোকানের নাম *<input name="shop_name" required></label>
<label>মালিকের নাম *<input name="owner_name" required></label>
<label>মোবাইল *<input name="phone" required></label>
<label>ইমেইল<input type="email" name="email"></label>
<label>ডোমেইন *<input name="domain" required placeholder="shopname.com"></label>
<label>প্রোডাক্ট<select name="product"><option value="pos">শুধু POS</option><option value="pos_website">POS + ওয়েবসাইট</option></select></label>
<label>মডেল<select name="billing_model"><option value="lifetime">এককালীন</option><option value="monthly">মাসিক</option></select></label>
<label>স্ট্যাটাস<select name="status"><option value="pending">Pending</option><option value="active">Active</option><option value="suspended">Suspended</option><option value="cancelled">Cancelled</option></select></label>
<label>হোস্টিং প্রোভাইডার<input name="hosting_provider" placeholder="Faridpur Web Host"></label>
<button class="btn">ক্লায়েন্ট যোগ করুন</button></form>
@include('admin._clients_table'){{ $clients->links() }}@endsection

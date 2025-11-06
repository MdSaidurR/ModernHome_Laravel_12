<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Product;
use App\Models\Review;

class AdminController extends Controller
{
     public function index(){
        $totalCategory = SubCategory::count();
        $totalProduct = Product::count();
        $totalReview = Review::count();
        return view('dashboard',compact('totalCategory','totalProduct','totalReview'));
    }
}

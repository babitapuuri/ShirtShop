<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

use App\Models\User; 
use App\Models\Orders; 
use App\Models\Clothes; 
use App\Models\Categories; 
use App\Models\OrderItem; 
use App\Models\Contact;

class AdminController extends Controller
{
    public function loginpage(){
        return view('admin.login-page');
    }
    public function login(Request $request){
        $validator = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]); 
        if($validator->passes()){
            if(Auth::guard('admin')->attempt(['email'=>$request->email,'password'=>$request->password])){
                if(Auth::guard('admin')->user()->role !="admin"){
                    Auth::guard('admin')->logout();
                    return redirect()->route('admin.loginpage')->with('error','You are not allowed to access this page');
                }
                return redirect()->route('admin.dashboard');
            }else{
                return redirect()->route('admin.loginpage')->with('error','Either email or password is incorrect');
            }
        }else{
            return redirect()->route('admin.loginpage')->withInput()->withErrors($validator);
        }
    }
    public function dashboard(){
        $totalUsers = User::where('role','customer')->count(); 
        $totalOrders = Orders::count(); 
        $totalProducts = Clothes::count(); 
        $totalCategories = Categories::count(); 
        $totalRevenue = OrderItem::sum('price'); 
        $recentOrders = OrderItem::with('users')->latest()->take(4)->get(); 

        return view('admin.dashboard',compact('totalUsers','totalOrders','totalProducts','totalCategories'
        ,'totalRevenue','recentOrders'));
    }
    public function orders(){
        return view('admin.orders');
    }
    public function products(){
        $products = Clothes::with('category')->orderBy('created_at','ASC')->get();
        $categories = Categories::orderBy('created_at','ASC')->get();
        return view('admin.products',compact('products','categories'));
    }
    public function contacts(){
        return view('admin.contacts');
    }

    public function addProduct(Request $req){
        $rules = [
            'name'=>'required|string',
            'category_id'=>'required|exists:categories,id',
            'price'=>'required|integer',
            'size'=>'required|string|in:XS,S,M,XM,L,XL,XLL',
            'description'=>'required|string',  
        ];
        if($req->hasFile('image')){
            $rules['image']='image';
        }
        $validator = Validator::make($req->all(),$rules);
        if($validator->fails()){
            return redirect()->route('admin.products')->withErrors($validator); 
        }
        $cloth = new Clothes(); 
        $cloth->name = $req->name;
        $cloth->category_id = $req->category_id; 
        $cloth->price = $req->price; 
        $cloth->description = $req->description; 
        $cloth->image = $req->image; 
        $cloth->sizes = $req->size;
        $cloth->save(); 
        if($req->image != ""){
            $image = $req->image; 
            $ext = $image->getClientOriginalExtension();
            $imageName = time().'.'.$ext;
            $image->move(public_path('uploads/clothes/'),$imageName);
            $cloth->image = $req->image;
            $cloth->save();
        }
        return redirect()->route('admin.products')->with('success','Cloth added successfully');
    }
    public function uProductpage($id){
        $product = Clothes::findOrFail($id);
        return view('admin.edit-product',$product);
    }
    public function uCategoryPage($id){
        return view('admin.edit-category');
    }
    public function updateProduct(){

    }
    public function deleteProduct(){

    }

    public function updateOrder(){

    }
  

    public function logout(){
        Auth::guard('admin')->logout();
        return redirect()->route('user.loginpage');
    }
}

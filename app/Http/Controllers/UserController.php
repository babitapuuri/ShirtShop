<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clothes;
use App\Models\Categories;
use App\Models\User;
use App\Models\Cart;
use App\Models\OrderItem; 
use App\Models\Orders;
use App\Models\Contact;

use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\Hash ;

class UserController extends Controller
{
    public function loginpage(){
        return view('Pages.login');
    }
    public function registerpage(){
        return view('Pages.register');
    }
    public function login(Request $request){
        $validator = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]); 
        if ($validator->passes()){
            if(Auth::attempt(['email'=>$request->email,'password'=>$request->password])){
                return redirect()->route('user.home');
            }else{
                return redirect()->route('user.loginpage')->with('error','Either email or password is incorrect.');
            }
        }else{
            return redirect()->route('user.loginpage')->withInput()->withErrors($validator); 
        }
    }
    public function register(Request $request){
        $validator = Validator::make($request->all(),[
            'full_name'=>'required|string',
            'email'=>'required|email',
            'password'=>'required|confirmed',
            'password_confirmation'=>'required'
        ]);
        if($validator->passes()){
            $user = new User(); 
            $user->name = $request->full_name; 
            $user->email = $request->email; 
            $user->password = Hash::make($request->password); 
            $user->role = 'customer'; 
            $user->phone = ''; 
            $user->address = '';
            $user->save(); 
            return redirect()->route('user.loginpage')->with('success','You have been successfully registered'); 
        }else {
            return redirect()->route('user.registerpage')->withInput()->withErrors($validator); 
        }
    }

    public function homepage(){
        $featuredClothes = Clothes::orderBy('created_at','ASC')->with('category')->take(4)->get();
        return view('Pages.index',compact('featuredClothes'));
    }
    public function aboutpage(){
        return view('Pages.about'); 
    }
    public function shoppage(){
        $clothes = Clothes::orderBy('created_at','ASC')->get();
        $categories = Categories::orderBy('created_at','ASC')->get(); 
        return view('Pages.shop',compact('clothes','categories'));
    }
    public function clothdetailpage($id){
        $cloth = Clothes::findOrFail($id);
        return view('Pages.detail',compact('cloth'));
    }

    public function contactuspage(){
        return view('Pages.contact'); 
    }
    public function cartpage(){
        $cartItems = Cart::with(['cloth','cloth.category'])->where('user_id',auth()->id())->get(); 
        return view('Pages.cart',compact('cartItems')); 
    }


    public function addtoCart(Request $req,$id){
        $validator = Validator::make($req->all(),[
            'size'=>'required|string|in:XS,S,M,L,XL',
        ]);
        $cloth = Clothes::findOrFail($id);
        if($validator->passes() && $cloth){
            $cart = new Cart(); 
            $cart->user_id = Auth::id()     ;
            $cart->cloth_id = $id; 
            $cart->price = $cloth->price;
            $cart->size = $req->size; 
            $cart->save(); 
            return redirect()->route('user.clothpage',$id)->with('success','Product added to cart successfully'); 
        }else {
            return redirect()->route('user.clothpage',$id)->with('error','Size is not selected'); 
        }
        
    }
    public function removeCartItem($id){
        if(Cart::where('user_id',Auth::id())){
            Cart::where('id',$id)->delete(); 
            return redirect()->route('user.cart')->with('success','Cart Item removed');
        }else {
            return redirect()->route('user.cart')->with('error','Something went wrong'); 
        }
    }
    public function orderspage(){
        $orders = OrderItem::where('user_id', Auth::id())->with('cloth')->latest()->get();
        $os = Orders::where('user_id',Auth::id())->with('orderitems')->get();
        return view('Pages.order', compact('orders','os'));
    }
    public function profilepage(){
        $orderItems = Auth::user()->orderItems()->with(['cloth','order'])->latest()->get(); 
        return view('Pages.profile',compact('orderItems'));
    }

    public function contact(Request $req){
        $validator = Validator::make($req->all(),[
            'first_name'=>'required|string',
            'last_name'=>'required|string',
            'email'=>'required|email',
            'subject'=>'required|in:general_inquiry,order_support,returns,wholesale',
            'message'=>'required|string'
        ]);
        if($validator->passes()){
            Contact::create([
                'username'=>$req->first_name.' '.$req->last_name,
                'email'=>$req->email,
                'subject'=>$req->subject,
                'message'=>$req->message
            ]);
            return redirect()->route('user.contact')->with('success','Your mail has been sent. It will be reviewed by us.');
        }else{
            return redirect()->route('user.contact')->withErrors($validator);
        }
        
    }
    public function logout(){
        Auth::logout();
        return redirect()->route('user.loginpage');
    }
}

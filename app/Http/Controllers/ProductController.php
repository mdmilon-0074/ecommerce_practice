<?php

namespace App\Http\Controllers;

use App\Models\cart1;

use App\Models\product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Darryldecode\Cart\Facades\CartFacade as Cart;



class ProductController extends Controller
{
      public function product(Request $request)
    {
        $ip =$request->ip();
        $product = product::get();
        $total_q = Cart::getTotalQuantity();
        $sub_total = Cart::getSubTotal();
        $total = Cart::getTotal();
        // $cart = cart1::where('user_ip','=',$ip)->latest()->get();
        $cart = Cart::getContent();
        return view('frontend.product',compact(['product','cart','total_q','sub_total','total']));
    }
    // public function add_cart(Request $request ,$id){
    //     $ipAddress =$request->ip();
    //     $is_cart= cart::where('product_id','=',$id)->where('user_ip','=',$ipAddress)->first();
    //     // dd($is_cart);
    //     if($is_cart !==null){
    //         $is_cart->quantity++;
    //         $is_cart->save();
    //         return redirect('product');


    //     }
    //     else{
            
    //     $cart = new cart();
    //     $cart->product_id=$id;
    //     $cart->user_ip=$ipAddress; 
    //     $cart->	quantity=1;
    //     $cart->save();
    //     return redirect('product');


    //     }
public function add_cart($id)
{

    $product = product::findOrFail($id);
    // dd($product->product_name);
    Cart::add([
        'id' => $product->id,
        'name' => $product->name,
        'price' => $product->price,
        'quantity' => 1,
    ]);
    $message = "your card is added";
         $sendto = "mdmilonrn0074@gmail.com"; 

    Mail::raw($message, function ($mail) use ($sendto) {

       $mail->to($sendto)
             ->subject('product cart');
    });


    return back()->with('success', 'Product added to cart!');
    
}


    public function show_cart(Request $request){
        $ipAddress =$request->ip();
        $cart = cart1::where('user_ip','=',$ipAddress)->get();
        // dd($cart);
        $cart->save();
    }
    public function delete_cart($id){
        $d_cart= cart1::find($id);
        $d_cart->delete();
        return redirect('product');
    }
    public function cart_clear(){
        Cart::clear();
        return redirect('product');
        

    }
    public function mail(){
        $send_to = "mdmilonrn0074@gmail.com"; 
    $message = "This is a test mail from Laravel.";

    Mail::raw($message, function ($mail) use ($send_to) {

       $mail->to($send_to)
             ->subject('Test Email Using Brevo');
    });

    return "Mail Sent Successfully!";
  }
}

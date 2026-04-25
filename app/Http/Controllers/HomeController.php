<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

use App\Models\Food;

use App\Models\Order;

use App\Models\Book;

use App\Models\Cart;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Str;

class HomeController extends Controller
{
    //
    public function my_home(){

        $data = Food::all();

        return view('home.index', compact('data'));
    }

    public function index(){
        if(Auth::id()){


            $usertype = Auth()->user()->usertype;

            if($usertype == 'user'){

                $data = Food::all();
                return view('home.index', compact('data'));
            }
            elseif($usertype == 'admin'){


                $total_user = User::where('usertype','=','user')->count();
                $total_food = Food::count();
                $total_order = Order::count();
                $total_delivered = Order::where('delevery_status','=','Delivered')->count();
                return view('admin.index', compact('total_user', 'total_food', 'total_order','total_delivered'));
            }


        }
    }

    public function add_cart(Request $request, $id)
    {

        if(Auth::id()){

            $food = Food::find($id);

            $cart_title = $food->title;
            $cart_detail = $food->detail;
            $cart_price = Str::remove('$', $food->price);
            $cart_image = $food->image;
        

            $data = new Cart;

            $data->title =  $cart_title;
            $data->detail =  $cart_detail;
            $data->price =  $cart_price*$request->quantity;
            $data->image =  $cart_image;
            $data->quantity =  $request->quantity;
            $data->userid = Auth()->user()->id;

            
            $data->save();

            return redirect()->back();
            
        }
        else
        {

            return redirect('login');
        }

    }

    public function my_cart()
    {

        $user_id = Auth()->user()->id;

        $data = Cart::where('userid','=',$user_id)->get();

        return view('home.my_cart', compact('data'));
    }

    public function remove_cart($id){

        $data = Cart::find($id);

        $data->delete();

        return redirect()->back();
    }

    public function confirm_order(Request $request){
        try{
            $user_id = Auth()->user()->id;

            $cart = Cart::where('userid', '=', $user_id)->get();

            foreach($cart as $cart)
            {
                $order = new Order;

                $order->name = $request->name;
                $order->email = $request->email;
                $order->address = $request->address;
                $order->phone = $request->phone;

                $order->title = $cart->title;
                $order->quantity = $cart->quantity;
                $order->price = $cart->price;
                $order->image = $cart->image;

                $order->save();
                $data = Cart::find($cart->id);
                $data->delete();
            }
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la commande.');
        }
    }

    public function book_table(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|digits:10',
            'n_guest' => 'required|integer|min:1',
            'time' => 'required',
            'date' => 'required|date|after:today',
        ]);

        $data = new Book;

        $data->phone = $request->phone;
        $data->guest = $request->n_guest;
        $data->time = $request->time;
        $data->date = $request->date;

        $data->save();
        return redirect()->back();
    }
}

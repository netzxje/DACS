<?php

namespace App\Http\Controllers;

use App\Models\feedback;
use App\Models\Users;
use App\Models\Bill;
use Carbon\Carbon;

use App\Models\Tour;
use App\Models\Tourist_destination;
use App\Models\Category;
use App\Models\History;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use SebastianBergmann\Diff\Chunk;

class BillController extends Controller
{
    public function getBill_Admin(){
        $userId = session('user_id');
        $user = Users::where('id', $userId)->first();

        $bill=Bill::paginate(10);
        foreach($bill as $item){
           $user=User::where('id',$item->userID)->first();
           $tour=Tour::where('tourID',$item->tourID)->first();
           $item->userID=$user->username ;
           $item->tourID=$tour->name ;
        } 
        return view('html/Admin.bill',compact('user','bill'));
    }

    public function searchBill(Request $request){
        $keyword = $request->get('keyword');
        $bill = Bill::where('ID', 'LIKE', '%' . $keyword . '%')
            ->orWhere('SDT', 'LIKE', '%' . $keyword . '%')
            ->orWhere('email', 'LIKE', '%' . $keyword . '%')
            ->orWhere('date', 'LIKE', '%' . $keyword . '%')
            ->get();
            foreach($bill as $item){
                $user=User::where('id',$item->userID)->first();
                $item->userID=$user ? $user->username : null;
             } 
        return response()->json($bill);

    }

    public function deleteBill(Request $request){
        $billid = $request->input('billID'); 
        $bill = Bill::findOrFail($billid);
        $bill->delete(); 
        return redirect()->route('bill');
    }

    public function getBill(Request $request){
       
            if(!session()->has('user_id')){
                return view('html.login-form');
            }else{
                $userId = session('user_id');
                $user=Users::where('id',$userId)->first();
                $tourID = trim($request->input('tourID'));
                $tour=Tour::where('tourID',$tourID)->first();
                $category=Category::where('categoryID',$tour->categoryID)->first();
                $tour->categoryID=$category->name;
            return view(view: 'html.bill',data: compact('user','tour'));

            }
            
        
    }

    public function InsertBill(Request $request){
        $userID=$request->input('userID');
        $tourID=$request->input('tourID');
        $SDT=$request->input('phone');
        $email=$request->input('email');
        $date=$request->input('booking_time');
        $price=$request->input('price');
        $formattedDate = Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');

        Bill::create([
            'userID'=>$userID,
            'tourID'=>$tourID,
            'SDT'=>$SDT,
            'email'=>$email,
            'date'=>$formattedDate,
            'price'=>$price,
       
        ]);
        History::create([
             'tourID'=>$tourID,
             'userID'=>$userID,
             'date'=>$formattedDate,
        ]);

        $tour=Tour::where('tourID',$tourID)->first();
        $tour->increment('booked_count');

        return redirect(route('home'));
        
    }


}
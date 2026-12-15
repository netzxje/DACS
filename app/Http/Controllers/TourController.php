<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\feedback;
use App\Models\Users;

use App\Models\Tour;
use App\Models\Tourist_destination;
use App\Models\Category;
use App\Models\History;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use SebastianBergmann\Diff\Chunk;

class TourController extends Controller
{
    public function getTourByCategoryID($categoryID){
        return Tour::where("categoryID",$categoryID)->get();
    }
    public function getTouristByCategory($categoryID){
        return Tourist_destination::where("categoryID",$categoryID)->get();
    }
    public function getFeedbackByCategoryId($categoryID){
        return feedback::where('categoryID',$categoryID)->get();
    }

    
    
    public function getTour_Admin(){
        $userId = session('user_id');
        $user = Users::where('id', $userId)->first();

        $tour = Tour::paginate(10);

        foreach ($tour as $item) {
            $category = Category::where('categoryID', $item->categoryID)->first();
            $item->categoryID = $category ? $category->name : null;
        }

        return view('html/Admin.tour', compact('tour', 'user'));
    }
  

    public function getCategory(){
        $userId = session('user_id');
        $user = Users::where('id', $userId)->first();

        $category=Category::paginate(10);
        return view('html/Admin.category',compact('user','category'));
    }

    public function getTourist(){
        $userId = session('user_id');
        $user = Users::where('id', $userId)->first();

        $tourist=Tourist_destination::paginate(10);
        foreach($tourist as $item){
            $category=Category::where('categoryID',$item->categoryID)->first();
            $item->categoryID=$category ? $category->name : null;
        }
        return view('html/Admin.tourist',compact('user','tourist'));
    }

    public function getFeedbackAdmin(){
        $userId = session('user_id');
        $user = Users::where('id', $userId)->first();

        $feedback=feedback::paginate(10);
        foreach($feedback as $item){
            $category=Category::where('categoryID',$item->categoryID)->first();
            $tour=Tour::where('tourID',$item->tourID)->first();
            $users=User::where('id',$item->userID)->first();
            $item->categoryID=$category ? $category->name : null;
            $item->tourID=$tour ? $tour->name : null;
            $item->userID=$users ? $users->username : null;
        }
        return view('html/Admin.feedback',compact('user','feedback'));
    }

    public function getInsertTour(){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        $category=Category::all();
        return view('html/Admin.Insert_tour',compact('user','category'));
    }

    public function InsertTour(Request $request)
    {
        $name = $request->input('name');
        $category = $request->input('category');
        $price = $request->input('price');
        $type1 = $request->input('type1');
        $type2 = $request->input('type2');
        $image = $request->input('image');  

        if ($request->hasFile('image')) {
            $image = $request->file('image'); 
    
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('frontend/img'), $imageName);
    
            $imagePath = 'frontend/img/' . $imageName; 
        }

        Tour::create([
            'name' => $name,
            'image_url' => $imagePath,
            'categoryID' => $category,
            'review_count' => 0,
            'booked_count' => 0,
            'price' => $price,
            'type1' => $type1,
            'type2' => $type2,
        ]);

        // Trả về phản hồi JSON
        return redirect()->route('Insert_tour')->with('success','Thêm tour thành công');
    }
  

    public function getInsertCategory(){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        return view('html/Admin.Insert_category',compact('user'));
    }

    public function InsertCategory(Request $request){
        $category=$request->input('category');
        Category::create([
            'name'=>$category,
        ]);
        return redirect()->route('Insert_category')->with('success','Thêm danh mục thành công');
    }


    public function getInsertTourist(){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        $category=Category::all();
        return view('html/Admin.Insert_tourist',compact('user','category'));
    }


    public function InsertTourist(Request $request){
        $name = $request->input('name');
        $category = $request->input('category');
        $information = $request->input('information');
        $image = $request->input('image');  

        if ($request->hasFile('image')) {
            $image = $request->file('image'); 
    
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('frontend/img'), $imageName);
    
            $imagePath = 'frontend/img/' . $imageName; 
        }

        Tourist_destination::create([
            'touristName' => $name,
            'image_url' => $imagePath,
            'categoryID' => $category,
            'tourist_destination'=>$information,
        ]);

        return redirect()->route('Insert_tourist')->with('success','Thêm địa điểm thành công');
    }


    public function getUpdateTour(Request $request){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        $tourID=$request->input('tourID');
        $tour=Tour::where('tourID',$tourID)->first();
        $category=Category::all();
        return view('html/Admin.Update_tour',compact('user','tour','category'));
    }
    public function UpdateTour(Request $request){
        $name = $request->input('name');
        $category = $request->input('category');
        $price = $request->input('price');
        $type1 = $request->input('type1');
        $type2 = $request->input('type2');
        $image = $request->input('image');  
        $tourID=$request->input('tourID');
        $tour=Tour::where('tourID',$tourID)->first();

        if ($request->hasFile('image')) {
            $image = $request->file('image'); 
    
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('frontend/img'), $imageName);
    
            $imagePath = 'frontend/img/' . $imageName; 
        } else {
            $imagePath = $tour->image_url; 
        }
         $tour->update([
            'name'=> $name,
            'categoryID'=>$category,
            'price'=>$price,
            'type1'=>$type1,
            'type2'=>$type2,
            'image_url' => $imagePath,
         ]);
        

        return redirect()->route('updatetour',['tourID'=>$tourID])->with('success','Cập nhật thành công');
    }


    public function getUpdateCategory(Request $request){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        $categoryID=$request->input('categoryID');
        $category=Category::where('categoryID',$categoryID)->first();
        return view('html/Admin.Update_category',compact('category','user'));


    }

    public function UpdateCategory(Request $request){
        $categoryID=$request->input('categoryID');
        $categoryname=$request->input('category');
        $category=Category::where('categoryID',$categoryID)->first();
        $category->update([
            'name'=>$categoryname,
        ]);
        return redirect()->route('updatecategory',['categoryID'=>$categoryID])->with('success','Cập nhật thành công');

    }

    public function getUpdateTourist(Request $request){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        $touristID=$request->input('touristID');
        $tourist=Tourist_destination::where('touristID',$touristID)->first();
        $category=Category::all();
        return view('html/Admin.Update_tourist',compact('category','user','tourist'));
    }
    public function UpdateTourist(Request $request){
        $name = $request->input('name');
        $category = $request->input('category');
        $information = $request->input('information');
        $image = $request->input('image');  
        $touristID=$request->input('touristID');
        $tourist=Tourist_destination::where('touristID',$touristID)->first();

        if ($request->hasFile('image')) {
            $image = $request->file('image'); 
    
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('frontend/img'), $imageName);
    
            $imagePath = 'frontend/img/' . $imageName; 
        } else {
            $imagePath = $tourist->image_url; 
        }
        $tourist->update([
            'categoryID'=>$category,
            'touristName'=>$name,
            'image_url'=> $imagePath,
            'tourist_destination'=>$information,
        ]);
       return redirect()->route('updatetourist',['touristID'=>$touristID])->with('success','Cập nhật thành công');


    }
        


    
    public function searchTour(Request $request)
    {
        $keyword = $request->get('keyword');
        $tours = Tour::where('name', 'LIKE', '%' . $keyword . '%')
            ->orWhere('categoryID', 'LIKE', '%' . $keyword . '%')
            ->orWhere('review_count', 'LIKE', '%' . $keyword . '%')
            ->orWhere('price', 'LIKE', '%' . $keyword . '%')
            ->orWhere('type1', 'LIKE', '%' . $keyword . '%')
            ->orWhere('type2', 'LIKE', '%' . $keyword . '%')
            ->orWhere('rate', 'LIKE', '%' . $keyword . '%')
            ->get();
            foreach ($tours as $item) {
                $category = Category::where('categoryID', $item->categoryID)->first();
                $item->categoryID = $category ? $category->name : null;
            }
    
        return response()->json($tours);
    }

    public function searchCategory(Request $request){
        $keyword = $request->get('keyword');
        $category = Category::where('categoryID', 'LIKE', '%' . $keyword . '%')
            ->orWhere('name', 'LIKE', '%' . $keyword . '%')->get();
    
        return response()->json($category);
    }

    public function searchTourist(Request $request){
        $keyword = $request->get('keyword');
        $tourist = Tourist_destination::where('touristID', 'LIKE', '%' . $keyword . '%')
            ->orWhere('touristName', 'LIKE', '%' . $keyword . '%')
            ->orWhere('categoryID', 'LIKE', '%' . $keyword . '%')
            ->orWhere('tourist_destination', 'LIKE', '%' . $keyword . '%')
            ->get();
            foreach ($tourist as $item) {
                $category = Category::where('categoryID', $item->categoryID)->first();
                $item->categoryID = $category ? $category->name : null;
            }
    
        return response()->json($tourist);
    }

    public function searchFeedback(Request $request){
        $keyword = $request->get('keyword');
        $feedback = feedback::where('id', 'LIKE', '%' . $keyword . '%')
            ->orWhere('tourID', 'LIKE', '%' . $keyword . '%')
            ->orWhere('content', 'LIKE', '%' . $keyword . '%')
            ->orWhere('rate', 'LIKE', '%' . $keyword . '%')
            ->get();
            foreach($feedback as $item){
                $category=Category::where('categoryID',$item->categoryID)->first();
                $tour=Tour::where('tourID',$item->tourID)->first();
                $users=User::where('id',$item->userID)->first();
                $item->categoryID=$category ? $category->name : null;
                $item->tourID=$tour ? $tour->name : null;
                $item->userID=$users ? $users->username : null;
            }
    
        return response()->json($feedback);
    }






    public function deleteFeedback(Request $request){
        $id = $request->input('id'); 
        $feedback = Feedback::findOrFail($id);
        $feedback->delete(); 
        return redirect()->route('feedback_admin');
    }

    public function deleteTour(Request $request) {
        $tourID = $request->input('tourID');
        $tour = Tour::where('tourID', $tourID)->first();
        $tour->delete();
        return redirect()->route('tour_admin');
    
    }

    public function deleteCategory(Request $request) {
        $categoryId = $request->input('categoryID'); 
        $category = Category::where('categoryID', $categoryId)->firstOrFail(); // Tìm danh mục theo ID
        $category->delete(); 
        return redirect()->route('category');
    }

    public function deleteTourist(Request $request){
        $touristId = $request->input('touristID'); 
        $tourist = Tourist_destination::where('touristID', $touristId)->firstOrFail(); // Tìm danh mục theo ID
        $tourist->delete(); 
        return redirect()->route('tourist');   
    }
    
    
    
    




    



    public function getHome(){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        return view('html.Home_page',data: compact('user'));

    }

    public function getBanahill(){
        $tour=$this->getTourByCategoryID(1);
        $tourist=$this->getTouristByCategory(1);
        $feedback=$this->getFeedbackByCategoryId(1);

        $feedbackData = $feedback->map(function($feedback) {
            $user = Users::where('id',$feedback->userID)->first(); 
            $tour=Tour::where('tourID',$feedback->tourID)->first();
            $feedback->username = $user->username;
            $feedback->tourname=$tour->name;
            return $feedback;
        })->chunk(2);

        $feedbackDataMobile = $feedback->map(function($feedback) {
            $user = Users::where('id',$feedback->userID)->first(); 
            $tour=Tour::where('tourID',$feedback->tourID)->first(); 
            $feedback->username = $user->username;
            $feedback->tourname=$tour->name;
            return $feedback;
        });

        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();

        return view('html.banahills',data: compact('tour','tourist','userId','feedbackData','feedbackDataMobile','user'));
    }

    public function getBanDaoSonTra(){
        $tour=$this->getTourByCategoryID(2);
        $tourist=$this->getTouristByCategory(2);

        $feedback=$this->getFeedbackByCategoryId(2);

        $feedbackData = $feedback->map(function($feedback) {
            $user = Users::where('id',$feedback->userID)->first(); 
            $tour=Tour::where('tourID',$feedback->tourID)->first();
            $feedback->username = $user->username;
            $feedback->tourname=$tour->name;
            return $feedback;
        })->chunk(2);

        $feedbackDataMobile = $feedback->map(function($feedback) {
            $user = Users::where('id',$feedback->userID)->first(); 
            $tour=Tour::where('tourID',$feedback->tourID)->first();
            $feedback->username = $user->username;
            $feedback->tourname=$tour->name;
            return $feedback;
        });
        
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();

        return view('html.bandaosontra',data: compact('tour','tourist','userId','feedbackData','feedbackDataMobile','user'));
    }
    public function getNguHanhSon(){

        $tour=$this->getTourByCategoryID(3);
        $tourist=$this->getTouristByCategory(3);

        $feedback=$this->getFeedbackByCategoryId(3);

        $feedbackData = $feedback->map(function($feedback) {
            $user = Users::where('id',$feedback->userID)->first(); 
            $tour=Tour::where('tourID',$feedback->tourID)->first();
            $feedback->username = $user->username;
            $feedback->tourname=$tour->name;
            return $feedback;
        })->chunk(2);

        $feedbackDataMobile = $feedback->map(function($feedback) {
            $user = Users::where('id',$feedback->userID)->first(); 
            $tour=Tour::where('tourID',$feedback->tourID)->first();
            $feedback->username = $user->username;
            $feedback->tourname=$tour->name;
            return $feedback;
        });
        
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();

        return view('html.nguhanhson',data: compact('tour','tourist','userId','feedbackData','feedbackDataMobile','user'));
    }
    public function getNuiThanTai(){

        $tour=$this->getTourByCategoryID(4);
        $tourist=$this->getTouristByCategory(4);

        $feedback=$this->getFeedbackByCategoryId(4);

        $feedbackData = $feedback->map(function($feedback) {
            $user = Users::where('id',$feedback->userID)->first(); 
            $tour=Tour::where('tourID',$feedback->tourID)->first();
            $feedback->username = $user->username;
            $feedback->tourname=$tour->name;
            return $feedback;
        })->chunk(2);

        $feedbackDataMobile = $feedback->map(function($feedback) {
            $user = Users::where('id',$feedback->userID)->first(); 
            $tour=Tour::where('tourID',$feedback->tourID)->first();
            $feedback->username = $user->username;
            $feedback->tourname=$tour->name;
            return $feedback;
        });
        
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();

        return view('html.nuithantai',data: compact('tour','tourist','userId','feedbackData','feedbackDataMobile','user'));
    }
    public function getHoiAn(){
        
        $tour=$this->getTourByCategoryID(5);
        $tourist=$this->getTouristByCategory(5);

        $feedback=$this->getFeedbackByCategoryId(5);

        $feedbackData = $feedback->map(function($feedback) {
            $user = Users::where('id',$feedback->userID)->first(); 
            $tour=Tour::where('tourID',$feedback->tourID)->first();
            $feedback->username = $user->username;
            $feedback->tourname=$tour->name;
            return $feedback;
        })->chunk(2);

        $feedbackDataMobile = $feedback->map(function($feedback) {
            $user = Users::where('id',$feedback->userID)->first(); 
            $tour=Tour::where('tourID',$feedback->tourID)->first();
            $feedback->username = $user->username;
            $feedback->tourname=$tour->name;
            return $feedback;
        });
        
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();

        return view(view: 'html.hoian',data: compact('tour','tourist','userId','feedbackData','feedbackDataMobile','user'));
    }

    public function getGioithieu(){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        return view(view: 'html.gioithieu',data: compact('user'));
    }
    
    public function getBlog(){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        return view(view: 'html.blog',data: compact('user'));
    }
    public function getLienhe(){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        return view(view: 'html.lienhe',data: compact('user'));
    }


    public function getHistory(){
        if(!session()->has('user_id')){
            return view('html.login-form');
        }else{
            $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        $bill=Bill::where('userID',$userId)->get();
        foreach($bill as $row){
            $tour=Tour::where('tourID',$row->tourID)->first();
            $category=Category::where('categoryID',$tour->categoryID)->first();
            $row->categoryName =  $category->name;
            $row->name =  $tour->name ;
            $row->image_url=$tour->image_url;
        }
        return view(view: 'html.history',data: compact('user','bill'));

        }
        
    }

    public function getFeedback(Request $request){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        $billID=$request->input('billID');
        $bill=Bill::where('ID',$billID)->first();
        $tour=Tour::where('tourID',$bill->tourID)->first();
        $category=Category::where('categoryID',$tour->categoryID)->first();
        $tour->categoryID=$category->name;
        return view('html.feedback',compact('user','bill','tour'));
       
    }
    public function InsertFeedback(Request $request){
        $userId = session('user_id');
        $rate=$request->input('rating');
        $tourID=$request->input('tourID');
        $tour=Tour::where('tourID',$tourID)->first();
        $categoryID=$tour->categoryID;
        $date=$request->input('date');
        $content=$request->input('content');

        feedback::create([
            'tourID'=>$tourID,
            'userID'=>$userId,
            'date'=>$date,
            'content'=>$content,
            'categoryID'=>$categoryID,
            'rate'=>$rate,
        ]);



        return redirect()->route('history');

    }

    public function getDashBoard(){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        $startDate=date('Y-m-d',strtotime('-1 month'));
        $endDate=date('Y-m-d');
        $revenueMonth=Bill::where('date','>=',$startDate)->where('date','<=',$endDate)->sum('price');
        $revenue=Bill::all()->sum('price');
        $userCount=Users::where('ma_quyen',1)->count();
        $employeeCount=User::where('ma_quyen',2)->count();
        $tourCount=Tour::count();
        $categoryCount=Category::count();
        $touristCount=Tourist_destination::count();
        $feedbackCount=feedback::count();

        return view('html/Admin.dashboard',compact('user','revenueMonth','revenue','userCount','employeeCount','tourCount','categoryCount','touristCount','feedbackCount'));
    }

    


    
   

    public function formatBookedCount($booked_count)
    {
        if ($booked_count >= 1000) {
            return $booked_count / 1000 . "k";
        }
        return $booked_count;
    }
}
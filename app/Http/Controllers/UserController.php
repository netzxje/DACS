<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Session;


class UserController extends Controller
{
  
    
    public function getUsers(){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        $users = Users::paginate(8);

        return view('html/Admin.account',compact('user','users'));
    }

    public function getInsertAccount(){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();

        return view('html/Admin.Insert_account',compact('user',));
    }

    public function searchUser(Request $request){
        $keyword = $request->get('keyword');
        $users = Users::where('id', 'LIKE', '%' . $keyword . '%')
            ->orWhere('username', 'LIKE', '%' . $keyword . '%')
            ->orWhere('email', 'LIKE', '%' . $keyword . '%')
            ->orWhere('ho', 'LIKE', '%' . $keyword . '%')
            ->orWhere('ten', 'LIKE', '%' . $keyword . '%')
            ->orWhere('SDT', 'LIKE', '%' . $keyword . '%')

            ->get();
    
        return response()->json($users);
    }

    public function deleteUser(Request $request){
        $id = $request->input('id'); 
      try {
        $user = Users::findOrFail($id);
        $user->delete(); 

        return redirect()->route('account');
      } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
      }
    }

    public function getUpdateAccount(Request $request){
        $userId = session('user_id');
        $user=Users::where('id',$userId)->first();
        $userIdUpdate = trim($request->input('userID'));
        $userUpdate=Users::where('id',$userIdUpdate)->first();

        return view('html/Admin.Update_account',compact('user','userUpdate'));

    }
    public function UpdateAccount(Request $request){
        $username=$request->input('username');
        $email_input=$request->input('email');
        $role=$request->input('role');
        $userID=$request->input('userID');
        $user=Users:: where('id',$userID)->first();

        $usernameExists = Users::where('username', $username)->where('id', '!=', $userID)->exists();
        $emailExists = Users::where('email', $email_input)->where('id', '!=', $userID)->exists();

        if($usernameExists){
           return redirect()->route('updateaccount',['userID'=>$userID])->with('error','Tài khoản đã tồn tại');
        }else if($emailExists){
            return redirect()->route('updateaccount',['userID'=>$userID])->with('error','Email đã tồn tại');
        }else{
            $user->update([
                'username'=> $username,
                'email'=> $email_input,
                'ma_quyen'=>$role,
            ]);
            return redirect()->route('updateaccount',['userID'=>$userID])->with('success','Cập nhật thành công');
        }
    }



    public function getUser_ByUserID($id){
        return Users::where("id",$id)->get();
    }

    
    public function CheckPassword($password, $username) {
        $user = Users::where('username', $username)->first();
    
        if (!$user) {
            return false;
        }
    
        if (Hash::check($password,$user->pass)) {
            return true; 
        } else {
            return false; 
        }
    }

    public function login(Request $request) {
        $action=$request->input('action');

        if($action =="signin"){
            $username = $request->input('username_login');
            $password = $request->input('password_login');
        
            $user = Users::where('username', $username)->first();
            if ($user && Hash::check($password, $user->pass)) {
                session(['user_id' => $user->id]);
        
                return response()->json([
                    'status' => 'success',
                    'user_id' => $user->id,
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tên tài khoản hoặc mật khẩu không đúng!'
                ]);
            }
        }else if($action =="signup"){
            $username=$request->input('username_signup');
            $password=$request->input('password_signup');
            $email_input=$request->input('email_signup');
            $confirmPassword=$request->input('confirmpassword_signup');
            $user=Users::where('username',$username)->first();
            $email=Users::where('email',$email_input)->first();
    
            
            if(strlen($username)<8 || strlen($username)>16){
                return response()->json([
                    'status' => 'error',
                    'message'=>"Tên đăng nhập từ 8-16 ký tự"
                ]);
    
            }else if($user){
                return response()->json([
                    'status' => 'error',
                    'message'=>"Tài khoản đã tồn tại"
                ]);
    
            }else if($email){
                return response()->json([
                    'status' => 'error',
                    'message'=>"Email đã được đăng ký"
                ]);
    
            }else if(strlen($password) < 8 || strlen($password) > 16){
                return response()->json([
                    'status' => 'error',
                    'message'=>"Mật khẩu từ 8-16 ký tự"
                ]);
    
            }else if($password!=$confirmPassword){
                return response()->json([
                    'status' => 'error',
                    'message'=>"Mật khẩu không trùng khớp"
                ]);
    
            }else {
                Users::create([
                    'username'=>$username,
                    'pass'=>bcrypt($password),
                    'email'=>$email_input,
                ]);
                return response()->json([
                    'status' => 'success',
                ]);
    
            }
        }
        
        
    }

    public function InsertUser(Request $request){
        $username=$request->input('username');
        $password=$request->input('password');
        $email_input=$request->input('email');
        $confirmPassword=$request->input('confirmpassword');
        $role=$request->input('role');
        $user=Users::where('username',$username)->first();
        $email=Users::where('email',$email_input)->first();

        
        if(strlen($username)<8 || strlen($username)>16){
           return redirect()->route('Insert_account')->with('error','Tài khoản từ 8-16 ký tự');

        }else if($user){
            return redirect()->route('Insert_account')->with('error','Tài khoản đã tồn tại');


        }else if($email){
            return redirect()->route('Insert_account')->with('error','Email đã tồn tại');


        }else if(strlen($password) < 8 || strlen($password) > 16){
            return redirect()->route('Insert_account')->with('error','Mật khẩu từ 8-16 ký tự');


        }else if($password!=$confirmPassword){
            return redirect()->route('Insert_account')->with('error','TMật khẩu không trùng khớp');


        }else {
            Users::create([
                'username'=>$username,
                'pass'=>bcrypt($password),
                'email'=>$email_input,
                'ma_quyen'=>(int)$role,
            ]);
            return redirect()->route('Insert_account')->with('success','Thêm tài khoản thành công');

        }
    }
    
   

    public function forgotPassword(Request $request){
        $email_input=$request->input('email');
        $email=Users::where('email',$email_input)->first();
        if ($email) {
            $otp = mt_rand(100000, 999999);
    
            $mail = new PHPMailer(true);
            $mail->CharSet = "UTF-8";
            $mail->IsSMTP(); 
            $mail->SMTPDebug = 0; 
            $mail->SMTPAuth = true; 
            $mail->SMTPSecure = 'ssl'; 
            $mail->Host = "smtp.gmail.com";
            $mail->Port = 465; 
            $mail->IsHTML(true);
            $mail->Username = "phannguyen12051998dn@gmail.com";
            $mail->Password = "xdxc olnd lcnq aitr";
            $mail->SetFrom("phannguyen12051998dn@gmail.com", "Người gửi");
            $mail->AddAddress($email_input, "Người nhận");
            $mail->Subject = "Mã OTP để đổi mật khẩu";
            $mail->Body = "Mã OTP của bạn là: " . $otp;
            
            // Lưu mã OTP vào session
            Session::put('otp', $otp);
            
            if (!$mail->send()) {
                return response()->json(['error' => 'Mailer Error: ' . $mail->ErrorInfo]);
            }else {
                Session::put('input_email_change', $email_input);

                return response()->json([
                    'status' =>'success']);

            }
        } else {
            return response()->json([
               'status'=>'error',
               'message'=>'Email không tồn tại',
            
            ]);
        }
    
    }

    public function check_otp(Request $request){
        $otp_email_input=$request->input('otp_email');
        $otp=Session::get('otp');
        if($otp==$otp_email_input){
            return response()->json([
                'status'=>'success',
            ]);
        }else {
            return response()->json([
                'status'=>'error',
                'message'=>'Mã otp không chính xác',
            ]);
        }
    }

    public function change_Password(Request $request){
        $password_input=$request->input('password');
        $confirm_password=$request->input('confirmpassword');
       if(strlen($password_input) < 8 || strlen($password_input) > 16){
        return response()->json([
            'status'=>'error',
            'message'=>'Mật khẩu từ 8-16 ký tự',
        ]);
       }else if($password_input !=$confirm_password){
        return response()->json([
            'status'=>'error',
            'message'=>'Mật khẩu không trùng khớp',
        ]);
       }else{
           $email=Session::get('input_email_change');
           $user=Users::where('email',$email)->first();

           $user->update([
              "pass"=>bcrypt($password_input),
           ]);
           return response()->json([
            'status'=>'success',
        ]);
       }
     }

     public function change_PasswordUser(Request $request){
        $request->validate([
            'MatKhauHienTai' => 'required|min:6',
            'MatKhauMoi' => 'required|min:8|max:16',
            'MatKhauXN' => 'required|same:MatKhauMoi',
        ], [
            'MatKhauHienTai.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'MatKhauMoi.required' => 'Vui lòng nhập mật khẩu mới.',
            'MatKhauXN.same' => 'Xác nhận mật khẩu không trùng khớp.',
        ]);
    
        $user_id = Session::get('user_id');
        $user = Users::where('id', $user_id)->first();
    
        if (!$user) {
            return redirect()->route('infouser')->with('error', 'Người dùng không tồn tại.');
        }
    
        if (!Hash::check($request->input('MatKhauHienTai'), $user->pass)) {
            return redirect()->route('infouser')->with('error', 'Mật khẩu hiện tại không chính xác.');
        }
    
        $user->update([
            'pass' => Hash::make($request->input('MatKhauMoi')),
        ]);
    
        return redirect()->route('infouser')->with('success', 'Đổi mật khẩu thành công.');
     }
     public function getInfoUser(){
        $user_id=Session::get('user_id');
        $user=Users::where('id',$user_id)->first();
       
        return view( 'html.info_user', compact(     'user'));
 
      }



    //  public function UpdateUser(Request $request){

    //     $ho_input = $request->input('ho');
    //     $ten_input = $request->input('ten');
    //     $username_input = $request->input('username');
    //     $email_input = $request->input('email');
    //     $sdt_input = $request->input('sdt');
        
        
    //     $user_id=Session::get('user_id');
    //     $user=Users::where('id',$user_id)->first(); 
        
    //     $usernameExists = Users::where('username', $username_input)->where('id', '!=',$user_id)->exists();
    //     $emailExists=Users::where('email',$email_input)->where('id','!=',$user_id)->exists();
    //     if($usernameExists){
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Tài khoản đã tồn tại',
    //         ]);
    //     }else if($emailExists){
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Email đã tồn tại',
    //         ]);
    //     }else if(strlen($username_input)<8 || strlen($username_input)>16){
    //             return response()->json([
    //                 'status'=>'error',
    //                 'message'=> 'Tên đăng nhập từ 8 đến 16 ký tự',
    //             ]);
    //     }else if(strlen($sdt_input)<9|| strlen($sdt_input)>12){
    //             return response()->json([
    //                 'status'=>'error',
    //                 'message'=> 'SDT từ 9 đến 12 số',
    //             ]);
    //     }else{
    //                 $user->update([
    //                     'ho' => $ho_input,
    //                     'ten' => $ten_input,
    //                     'username' => $username_input,
    //                     'email' => $email_input,
    //                     'SDT' => $sdt_input,
    //                 ]);
    //                 return response()->json([
    //                     'status' => 'success',
    //                 ]);
    //     }
        
    //  }

    public function UpdateUser(Request $request)
    {
        $ho_input = $request->input('ho');
        $ten_input = $request->input('ten');
        $username_input = $request->input('username');
        $email_input = $request->input('email');
        $sdt_input = $request->input('sdt');
    
        $user_id = Session::get('user_id');
        $user = Users::where('id', $user_id)->first();
    
        $usernameExists = Users::where('username', $username_input)->where('id', '!=', $user_id)->exists();
        $emailExists = Users::where('email', $email_input)->where('id', '!=', $user_id)->exists();
    
        if ($usernameExists) {
            return redirect()->route('infouser')->with('error', 'Tài khoản đã tồn tại');
        }
    
        if ($emailExists) {
            return redirect()->route('infouser')->with('error', 'Email đã tồn tại');
        }
    
        if (strlen($username_input) < 8 || strlen($username_input) > 16) {
            return redirect()->route('infouser')->with('error', 'Tên đăng nhập từ 8 đến 16 ký tự');
        }
    
        if (!is_null($sdt_input) && (strlen($sdt_input) < 9 || strlen($sdt_input) > 12)) {
            return redirect()->route('infouser')->with('error', 'Số điện thoại từ 9 đến 12 số');
        }
    
        // Cập nhật thông tin người dùng
        $user->update([
            'ho' => $ho_input,
            'ten' => $ten_input,
            'username' => $username_input,
            'email' => $email_input,
            'SDT' => $sdt_input,
        ]);
    
        return redirect()->route('infouser')->with('success', 'Cập nhật thành công');
    }
    

    

     
    

    
}
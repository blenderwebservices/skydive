<?php

namespace App\Http\Controllers\Admin;

use App\User;
use Cartalyst\Sentinel\Laravel\Facades\Activation;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Cartalyst\Sentinel\Roles\EloquentRole;
use Cartalyst\Sentinel\Users\EloquentUser;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

const USERS = 'pages/admin/users/';

class Users extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $users = EloquentUser::whereNull('is_partner')->get();
        return view(USERS.'index')
            ->with('users', $users);
    }

    public function indexPartner()
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $agenc = EloquentUser::where('is_partner', true)->get();
        return view(USERS.'indexPartner')
            ->with('agenc', $agenc);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(USERS.'create');
    }

    public function createPartner()
    {
        return view(USERS.'createPartner');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (Sentinel::inRole('admin')==false || Sentinel::inRole('partner-registrer')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $this->validate($request, [
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|max:255|unique:users',
            'password' => 'required',
        ]);

        $user = null;

        if ($request->get('activate')=='activate') {
            $data = $request->all();
            $user = Sentinel::registerAndActivate($data);
            Session::flash('alert-success', 'User Registered and Activated Successfully!');
        } else {
            $data = $request->all();
            $user = Sentinel::register($data);
            Session::flash('alert-success', 'User Registered Successfully!, Wait for the Webmaster to Activate the Account');
        }

        if ($user==null) {
            Session::flash('alert-warning', 'Error: Could Not Register User');
            return  redirect()->route('users.create');
        }

        Session::flash('alert-success', 'User Registered Successfully');
        return  redirect()->route('users.index');
    }

    public function storePartner(Request $request)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $this->validate($request, [
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'fee' => 'numeric|required',
            'dropzone' => 'numeric|max:3',
            'email' => 'required|max:255|unique:users',
            'password' => 'required',
        ]);

        $user = null;
        $role = Sentinel::findRoleById(5);

        $data = $request->all();
        $user = Sentinel::registerAndActivate($data);
        $user->is_partner = true;
        $user->is_partner_commission = $request->get('fee');
        $user->dropzone = $request->get('dropzone');
        $user->update();
        $role->users()->attach($user);
        $role->save();
        Session::flash('alert-success', 'User Registered and Activated Successfully!');

        if ($user==null) {
            Session::flash('alert-warning', 'Error: Could Not Register User');
            return  redirect()->route('users.create');
        }

        Session::flash('alert-success', 'User Registered Successfully');
        return  redirect()->route('users.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $user = Sentinel::findById($id);
        if ($user!=null) {
            return response()->json($user);
        } else {
            return null;
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $u = Sentinel::findById($id);
        if ($u!=null) {
            return view(USERS.'edit')
                ->with('user', $u);
        }
        Session::flash('alert-danger', 'Error. User Does Not Exist!');
        return redirect()->route('users.index');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $user = User::find($id);
        if ($user==null) {
            Session::flash('alert-danger', 'Error Updating!');
            return view(USERS.'edit')
                ->with('user', $user);
        }

        $this->validate($request, [
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|max:255',
            'dropzone' => 'required',
        ]);

        $data = $request->all();
        $user->dropzone = $request->get('dropzone');
        $user->update();

        Session::flash('alert-success', 'User Updated Successfully!');
        return  redirect()->route('users.edit', ['users'=>$id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $user = Sentinel::findById($id);
        $user->delete();

        Session::flash('alert-success', 'User Deleted Successfully!');
        return redirect()->route('users.index');
    }

    public function activateUser(Request $request)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $this->validate($request, [
            'user_id' => 'required',
        ]);
        $user = Sentinel::findById($request->get('user_id'));
        if ($user!=null) {
            if (Activation::exists($user)!=false) {
                Session::flash('alert-warning', 'User Already Activated!');
            } else {
                $act = Activation::create($user);
                if (Activation::complete($user, $act->code)) {
                    Session::flash('alert-success', 'User Activation Completed Successfully!');
                } else {
                    Session::flash('alert-warning', 'Error: Could Not Complete Activation!');
                }
            }
        } else {
            Session::flash('alert-danger', 'Error. User Does Not Exist!');
        }
        return redirect()->back();
    }

    public function deactivateUser(Request $request)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $this->validate($request, [
            'user_id' => 'required',
        ]);
        $user = Sentinel::findById($request->get('user_id'));

        if ($user!=null) {
            if (Activation::completed($user)==null) {
                Session::flash('alert-warning', 'User IS Inactive!');
            } else {
                if (Activation::remove($user)) {
                    Session::flash('alert-success', 'User Deactivated Successfully!');
                } else {
                    Session::flash('alert-warning', 'Error: Could Not Deactivate User!');
                }
            }
        } else {
            Session::flash('alert-danger', 'Error. User Does Not Exist!');
        }
        return redirect()->route('users.index');
    }

    public function printList()
    {
        return 'Print List';
    }

    /*
     * USER ADD ROLE
     */
    public function roleAdd($id)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $u = Sentinel::findById($id);
        return view(USERS.'roleAdd')
            ->with('user', $u)
            ->with('roles', EloquentRole::all());
    }
    public function roleAddDo(Request $request, $id)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $user = Sentinel::findById($id);

        if ($user==null) {
            Session::flash('alert-danger', 'Error. User Does Not Exist!');
            return redirect()->route('users.roleAdd', ['users'=>$id]);
        }
        $role = Sentinel::findRoleById($request->get('role'));
        if ($role==null) {
            Session::flash('alert-danger', 'Error. Role Does Not Exist!');
            return redirect()->route('users.roleAdd', ['users'=>$id]);
        }

        if ($user->inRole($role)) {
            Session::flash('alert-warning', 'Error. User Already in Role!');
            return redirect()->route('users.roleAdd', ['users'=>$id]);
        }

        $role->users()->attach($user);
        $role->save();
        return redirect()->route('users.roleAdd', array('users'=>$id));
    }
    public function roleSub($id)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $u = Sentinel::findById($id);
        return view(USERS.'roleSub')
            ->with('user', $u)
            ->with('roles', $u->roles);
    }
    public function roleSubDo(Request $request, $id)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        $user = Sentinel::findById($id);
        if ($user==null) {
            return redirect()->route('users.roleSub');
        }
        $role = Sentinel::findRoleById($request->get('role'));
        if ($role==null) {
            return redirect()->route('users.roleSub');
        }

        $role->users()->detach($user);
        $role->save();
        return redirect()->route('users.roleSub', array('users'=>$id));
    }

    public function resetPartnersPassword($password)
    {
        if (Sentinel::inRole('admin')==false) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }

        if (strlen($password) <= 0 || strlen($password) > 16) {
            Session::flash('alert-danger', 'Wrong Password Length');
            return redirect()->back();
        }

        $hasher = Sentinel::getHasher();
        User::where('is_partner', true)
            ->update(['password' => $hasher->hash('12345')]);

        Session::flash('alert-info', 'Partners Password Updated Successfully');
        return redirect()->back();
    }

    public function emailComposerForm(Request $request)
    {
        if (!Sentinel::inRole('admin')) {
            Session::flash('alert-warning', 'Unauthorized');
            return redirect()->back();
        }
        return view('pages.admin.users.mail_composer');
    }

    public function emailComposerDo(Request $request)
    {
        $this->validate($request, [
            'dropzone' => 'required|numeric',
            'userType' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);

        //
        $dz = $request->get('dropzone');
        $ut = $request->get('userType');
        $sj = $request->get('subject');
        $mj = $request->get('message');
        //
        Log::info('DZ: '.$dz .'UT: '.$ut .'SJ: '.$sj .'MJ: '.$mj);

        $users = null;
        $emailAddressesArray = array();
        $success = false;
        switch ($ut) {
            case 'partners':
                $users = User::where('is_partner', true)->where('dropzone', $dz)->get();
                break;
            default:
                null;
        }

        foreach ($users as $u) {
            array_push($emailAddressesArray, $u->email);
        }

        Log::info('Emails -> '.implode(' | ', $emailAddressesArray));
        $success = $this->sendUsersMailNotice($emailAddressesArray, $sj, $mj, $dz);
        if (!$success) {
            Session::flash('alert-danger', 'There was an error');
            return redirect()->back();
        }
        Session::flash('alert-success', 'Message Sent Successfully');
        return redirect()->route('users.index');
    }

    public function sendUsersMailNotice($emailAddressesArray, $subject, $message, $dropzone)
    {
        if ($emailAddressesArray == null) {
            return false;
        }
        Mail::send(
            'mail/mail_partners_notice',
            array('bodyMessage' => $message, 'dz_id' => $dropzone, 'subject' => $subject),
            function ($m) use ($emailAddressesArray, $subject, $message) {
                $m->to('info@skydivepuertoescondido.com')
                    ->from('info@skydivecuautla.com', 'Paracaidismo Cuautla, Puebla & Puerto Escondido')
                    ->bcc($emailAddressesArray)
                    ->subject($subject);
            }
        );
        return true;
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;
use App\Models\Staff;
use App\Models\User;
use App\Models\PermissionType;
use App\Models\PermissionOtp;
use App\Models\Permission;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Mail\MailOtp;
use Illuminate\Support\Facades\Mail;
use PDF;
use App\Mail\PermissionMail;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use App\Notifications\PermissionNotification;
use App\Services\ExportService;
use JWTHelper;

class PermissionController extends Controller
{
    public function __construct()
    {
        // $this->middleware('guest')->except(['izin', 'save', 'otpCreate', 'otp']);
        // $this->middleware('auth')->except(['index']);
    }

    public function index(Request $request)
    {
        if($request->data) {
            $limit = request('length');
            $start = request('start');
            $draw = request('draw');
            $page = ($start / $limit) + 1;

            $s['searchByFromdate'] = $request->searchByFromdate;
            $s['searchByTodate'] = $request->searchByTodate;
            $s['type'] = $request->type ?? "Izin";
            $s['corp'] = $request->corp ?? "1";
            $s['atasan'] = $request->atasan;
            $s['hr'] = $request->hr;
            $s['is_done'] = $request->is_done;
            $s['search'] = request('search')['value'];

            if($request->data == 'all') {
                $data = Permission::with(['bisnis', 'div'])
                    ->where(function ($query) use ($s) {
                        if($s['searchByFromdate'] != "") {
                            $query
                            ->where('from', '>=', $s['searchByFromdate']);
                        }
                        if($s['searchByTodate'] != "") {
                            $query
                            ->where('to', '<=', $s['searchByTodate']);
                        }
                        if($s['corp'] != "") {
                            $query
                            ->where('corp', $s['corp']);
                        }
                        if($s['type'] != "") {
                            $query
                            ->where('type', $s['type']);
                        }
                        if($s['search'] != "") {
                            $query->whereRaw('LOWER(name) LIKE \'%'.trim(strtolower($s['search'])).'%\'')
                            ->orWhereRaw('LOWER(nik) LIKE \'%'.trim(strtolower($s['search'])).'%\'')
                            ->orWhereRaw('LOWER(jabatan) LIKE \'%'.trim(strtolower($s['search'])).'%\'');
                        }
                        $query->where('status_atasan', $s['atasan']);
                    });

                    $data->orderBy('id', 'desc');

                    $totalData = $data->get()->count();
                    $data = $data->skip($start)->take($limit)->get();
        
                    $permission_type = PermissionType::all();
                    if ($request->ajax()) {
                        $allData = DataTables::of($data)
                            ->addIndexColumn()
                            ->addColumn('action', function ($row) use ($permission_type) {
                                $media = 0;
                                if($row->type == 'Izin') {
                                    $pdf = PDF::loadView('pages.permission.izin_pdf', array('data' => $row, 'permission_type' => $permission_type));
                                    $ext = explode('.', $row->media);
                                    if($row->media != null) {
                                        $media = new \stdClass();
                                        $media->type = 'data:image/'.$ext[1].';base64,';
                                        $media->src = json_encode(url('public/storage/izin/'.$row->id_employee.'/'.$row->media));
                                        $media = json_encode($media);
                                    }
                                }
                                else if($row->type == 'Cuti') {
                                    $pdf = PDF::loadView('pages.permission.cuti_pdf', array('data' => $row));
                                }
                                else {
                                    $pdf = PDF::loadView('pages.permission.out_pdf', array('data' => $row));
                                }
        
                                $pdfContent = $pdf->output();
            
                                $base64Pdf = base64_encode($pdfContent);
        
                            $btn = '<a href="#" data-row=\''.json_encode($row).'\' data-img=\''.$media.'\' data-pdf=\''.json_encode($base64Pdf).'\' class="btn btn-secondary btn-sm permission-detail" data-toggle="tooltip" title="Ubah"><i class="fa fa-edit"></i></a>';
                                return $btn;
                            })
                            ->addColumn('name', function ($row) {
                                return $row->nik.' / '.$row->name.' / '.$row->jabatan;
                            })
                            ->rawColumns(['action','name'])
                            ->with([
                                'page' => $page,
                                'recordsTotal' => $totalData,
                                'draw' => $draw,
                            ])
                            ->setFilteredRecords($totalData)
                            ->make(true);
                    return $allData;
                }
            }
        }

        return view('pages.permission.show');
    }

    public function izin(Request $request)
    {
        $allowType = ["Izin", "Cuti", "Keluar"];

        $type = $request->get('type');

        if($type && !in_array($type, $allowType)) {
            abort(404);
        }

        if($type == 'Izin') {
            $typeIzin = PermissionType::all();
            if($request->tovar == '1') {
                return response()->json(['status' => true, 'data' => view('pages.permission.izin', compact('typeIzin'))->render()]);
            }
            return view('pages.permission.izin', compact('typeIzin'));
        }
        else if($type == 'Cuti') {
            if($request->tovar == '1') {
                return response()->json(['status' => true, 'data' => view('pages.permission.cuti')->render()]);
            }
            return view('pages.permission.cuti');
        }
        else if($type == 'Keluar') {
            if($request->tovar == '1') {
                return response()->json(['status' => true, 'data' => view('pages.permission.out')->render()]);
            }
            return view('pages.permission.out');
        }

        $employee = Staff::where(function($query){
            $query
            ->whereNotNull('nik')
            ->whereNotNull('Email')
            ->where('email','!=', '')
            ->where('email','!=', '0')
            ->whereNull('resign');
        })->get();

        Breadcrumbs::for('app.izin.home', function (BreadcrumbTrail $trail) use ($type) {
            if (!$type) {
                $trail->push('Home', route('app.izin.home'));
            } else {
                $trail->push('Home', route('app.izin.home'));
                $trail->push(ucfirst($type), route('app.izin.home'));
            }
        });

        return view('pages.permission.index', compact('employee'));
    }

    public function save(Request $request)
    {
        DB::beginTransaction();

        try{
            $rules = [];
            $rules['type'] = 'required|in:Izin,Cuti,Keluar';
            $rules['id'] = 'required|integer';
            $rules['jabatan'] = 'required';
            $rules['nama'] = 'required';
            $rules['nik'] = 'required';
            $rules['divisi'] = 'required';
            $rules['corp'] = 'required|integer';
            $rules['dept'] = 'required|integer';
            $rules['email'] = 'required|email';
    
            if($request->type == 'Izin') {
                $rules['izin'] = 'required';
                $rules['from'] = 'required|date_format:d-m-Y';
                $rules['to'] = 'required|date_format:d-m-Y';
                $rules['time_from'] = 'required|date_format:H:i';
                $rules['time_to'] = 'required|date_format:H:i';
                $rules['ket'] = 'required|in:Sakit,Pernikahan,Keluarga,Check Up,Lainnya,Dinas Luar Kota,Dinas Luar Kantor';
                $rules['ket_lainnya'] = 'required_if:ket,Lainnya';
                if($request->izin == 4) {
                    $rules['file'] = 'required_if:ket,Sakit,Pernikahan,Keluarga,Check Up,Lainnya';
                }
            }
            else if($request->type == 'Cuti') {
                $rules['from'] = 'required|date_format:d-m-Y';
                $rules['to'] = 'required|date_format:d-m-Y';
                $rules['date_enter'] = 'required|date_format:d-m-Y';
                $rules['days'] = 'required|integer';
                $rules['ket'] = 'required';
                $rules['work1'] = 'required_without_all:work2,work3,work4';
                $rules['work2'] = 'required_without_all:work1,work3,work4';
                $rules['work3'] = 'required_without_all:work1,work2,work4';
                $rules['work4'] = 'required_without_all:work1,work2,work3';
                // $rules['work_replacement'] = 'required';
            }
            else if($request->type == 'Keluar') {
                $rules['from'] = 'required|date_format:d-m-Y';
                $rules['ket'] = 'required';
                $rules['time_from'] = 'required|date_format:H:i';
                $rules['time_to'] = 'required|date_format:H:i';
            }
    
            $validator = Validator::make($request->all(), $rules);
    
            if ($validator->fails()) {
                return response()->json(['status' => false, 'error' => $validator->errors()]);
            }
    
            $pathFile = 'storage/app/public/izin/'.$request->id.'/';
            if (!File::exists(base_path($pathFile))) {
                File::makeDirectory(base_path($pathFile), 0775, true);
            }
    
            $data = new Permission;
            $data->type = $request->type;
            $data->id_employee = $request->id;
            $data->name = $request->nama;
            $data->nik = $request->nik;
            $data->jabatan = $request->jabatan;
            $data->corp = $request->corp;
            $data->dept = $request->dept;
            $data->divisi = $request->divisi;
            $data->email = $request->email;

            $atasan = Staff::where(function($query){
                $query->where('position', 'like', '%manager%')->orWhere('position', 'like', '%supervisor%')->where('position', 'not like', '%Asst%');
            })
            ->where('corp', $data->corp)
            ->where('dept', $data->dept)
            ->whereNull('resign')
            ->first();

            if ($atasan) {
                $data->id_atasan = $atasan->id;
                $data->atasan = $atasan->name;
                $data->email_atasan = $atasan->email;
            }
    
            $hr = User::find(env('ADMIN_HR', 51));
            $data->hr = $hr->name;
            $data->id_hr = $hr->id;
    
            $send = [];

            $staff = Staff::find($data->id_employee);
            $services = new \App\Services\ExportService();

            $attach = null;
            
            if ($request->type == 'Izin') {
                $data->from = Carbon::createFromFormat('d-m-Y', $request->from)->format('Y-m-d');
                $data->to = Carbon::createFromFormat('d-m-Y', $request->to)->format('Y-m-d');
                $data->time_from = $request->time_from;
                $data->time_to = $request->time_to;
                $data->id_permission_type = $request->izin;
                $data->ket = $request->ket;
    
                if($request->ket == 'Lainnya') {
                    $data->ket_lainnya = $request->ket_lainnya;
                }
    
                $date = now()->format('ymdHis');
    
                if($request->izin == 4 && $request->file) {
                    $fileName =  $date . '.'. $request->file->extension();
                    $request->file->move('storage/app/public/izin/'.$request->id, $fileName);
                    // $request->file->storeAs('izin/'.$request->id, $fileName); // buat di server
                    $data->media = $fileName;
                    $attach = base_path($pathFile.$fileName);
                }

                $permission_type = PermissionType::all();
    
                $html = view('pages.permission.izin_pdf')->with(compact('data', 'permission_type'))->render();
            
                $pdfFile = 'storage/app/public/izin/'.$request->id.'/file.pdf';
            }
            else if ($request->type == 'Cuti') {
                $data->from = Carbon::createFromFormat('d-m-Y', $request->from)->format('Y-m-d');
                $data->to = Carbon::createFromFormat('d-m-Y', $request->to)->format('Y-m-d');
                $data->date_enter = Carbon::createFromFormat('d-m-Y', $request->date_enter)->format('Y-m-d');
                $data->days = $request->days;
                $data->ket = $request->ket;
                $data->work1 = $request->work1;
                $data->work2 = $request->work2;
                $data->work3 = $request->work3;
                $data->work4 = $request->work4;
                $data->work_replacement = $request->work_replacement;
                $data->created_at = Carbon::now()->format('Y-m-d H:i:s');
    
                $html = view('pages.permission.cuti_pdf')->with(compact('data'))->render();
            
                $pdfFile = 'storage/app/public/izin/'.$request->id.'/cuti.pdf';
            }
            else {
                $data->from = Carbon::createFromFormat('d-m-Y', $request->from)->format('Y-m-d');
                $data->to = Carbon::createFromFormat('d-m-Y', $request->from)->format('Y-m-d');
                $data->ket = $request->ket;
                $data->time_from = $request->time_from;
                $data->time_to = $request->time_to;
    
                $html = view('pages.permission.out_pdf')->with(compact('data'))->render();
            
                $pdfFile = 'storage/app/public/izin/'.$request->id.'/out.pdf';
            }
    
            $otp = PermissionOtp::where('email', 'like', $request->email)
                ->where('otp', $request->otp)
                ->orderBy('id', 'DESC')
                ->first();

            $otp->is_used = 1;

            $otp->save();
    
            switch ($data->type) {
                case 'Keluar': $notif_type = 'Izin Keluar'; break;
                case 'Cuti': $notif_type = 'Cuti'; break;
                default: $notif_type = 'Izin'; break;
            }

            $path = base_path($pdfFile);
    
            PDF::loadHTML($html)->save($path);

            $token = JWTHelper::encode([ 'permission' => $data->id ], JWTHelper::jwtSecretKey, JWTHelper::algoJwt);
            $link = url('permission/pdf', ['token' => $token]);

            if($data->type == 'Izin') {
                $msg = [
                    $data->name.'/'.$data->nik, 
                    $data->jabatan, 
                    $data->divisi, 
                    $data->permissionType->type, 
                    $data->from, 
                    $data->time_from, 
                    $data->to, 
                    $data->time_to, 
                    $data->ket, 
                    ($data->ket_lainnya ? ' - '.$data->ket_lainnya : ''), 
                    $link
                ];
            }
            else if($data->type == 'Cuti') {
                $msg = [
                    $data->name.'/'.$data->nik, 
                    $data->jabatan, 
                    $data->divisi, 
                    $data->from, 
                    $data->to, 
                    $data->days, 
                    $data->date_enter, 
                    $data->ket, 
                    $data->work1, 
                    $data->work2, 
                    $data->work3, 
                    $data->work4, 
                    $data->work_replacement, 
                    $link
                ];
            }
            else {
                $msg = [
                    $data->name.'/'.$data->nik, 
                    $data->jabatan, 
                    $data->divisi, 
                    $data->from, 
                    $data->time_from, 
                    $data->time_to, 
                    $data->ket, 
                    $link
                ];
            }

            $data->link = $link;

            $data->save();

            $message = vsprintf(config('whatsapp.permission.'.$data->type), $msg);

            $services = new ExportService();
            $wasap = $services->vonAgeWA($staff->kontak, $message);

            if(!isset($wasap->message_uuid)) {
                $send[] = Mail::to($data->email)->send(
                    new PermissionMail($data, $path, $attach)
                );
            }

            $notif = config('notificationmessage.izin');
            $notif = sprintf($notif, $data->name, $notif_type, $data->from);

            $users = User::whereHas('div', function($query) {
                $query->where('id', 3);
            })
            ->orWhere('id', 1)
            ->orWhere('id', env('ADMIN_HR', 51))
            ->get();

            foreach ($users as $user) {
                $user->notify(new PermissionNotification($data, $notif));
            }

            DB::commit();
            return response()->json(['status' => true, 'data' => $data]);
        } catch (\Exception $e) {
            DB::rollBack();
            $error = [$e->getMessage()];
            dd($error);
        }
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'acc_hr' => 'required|integer',
            'reason' => 'required_if:ket,acc_hr,2',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors());
        }
    }

    public function otpCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'error' => $validator->errors()]);
        }

        $otp = PermissionOtp::where('email', 'like', $request->email)
            ->where('created_at', '>', Carbon::now()->subMinutes(60)->toDateTimeString())
            ->where('is_used', 0)
            ->orderBy('id', 'DESC')
            ->first();

        if (!$otp || $request->resend == '1') {
            $otp = new PermissionOtp;
            $otp->email = $request->input('email');
            $otp->otp = rand(10000,99999);
            $otp->save();

            $message = sprintf(config('whatsapp.permission.otp'), $otp->otp);

            $staff = Staff::where('email', $request->email)->first();

            $services = new ExportService();
            $wasap = $services->vonAgeWA($staff->kontak, $message);

            if(!isset($wasap->message_uuid)) {
                Mail::to($otp->email)->send(new MailOtp($otp->otp));
            }
        }

        return response()->json(['status'=>true, 'otp' => $otp]);
    }

    public function otp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'error' => 'Otp required.']);
        }

        // otp expired 60 minute
        $data = PermissionOtp::where('email', $request->email)
            ->where('created_at', '>', Carbon::now()->subMinutes(60)->toDateTimeString())
            ->where('is_used', 0)
            ->orderBy('id', 'DESC')
            ->first();

        if (!$data || !$data->count() > 0)
            return response()->json(['status' => false, 'error' => "OTP Salah."]);

        if($data->otp != $request->input('otp'))
            return response()->json(['status' => false, 'error' => "OTP Salah."]);

        return response()->json(['status' => true, 'data' => $data]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;
use Intervention\Image\Facades\Image;
use App\Models\Member\InfoPersonal;
use App\Models\Member\InfoChildDetails;
use App\Models\Member\InfoAcademic;
use App\Models\Member\InfoCompany;
use App\Models\Member\InfoStudent;
use App\Models\Member\InfoOther;
use App\Models\Member\InfoDocument;
use App\Models\Master\MemberType;
use App\Models\Master\MastQualification;
use App\Models\User;

class ProfileController extends Controller
{

    /**________________________________________________________________________
     * Member Profile
     * ________________________________________________________________________
     */
    function profile_show($id){
        $user = User::findOrFail($id);
        $infoPersonal = $user->infoPersonal;
        $infoCompany = $user->infoCompany;
        $infoBank = $user->infoBank;
        $infoOther = $user->infoOther;
        $infoDocument = $user->infoDocument;

        return view('profile.show', compact('user','infoPersonal','infoCompany','infoBank','infoOther','infoDocument'));
    }
    public function infoOtherUpdate(Request $request, InfoOther $id)
    {
        $id->update([
            // 'designation'=> $request->designation,
            // 'company_name'=> $request->company_name,
            'about_me'=> $request->about_me,
            // 'nick_name'=> $request->nick_name,
            // 'phone_number'=> $request->phone_number,
            // 'cover_photo'=> $request->cover_photo,
            // 'favorite'=> $request->favorite,

            'facebook_url'=> $request->facebook_url,
            'youtube_url'=> $request->youtube_url,
            'instagram_url'=> $request->instagram_url,
            'twitter_url'=> $request->twitter_url,
            'linkedin_url'=> $request->linkedin_url,
        ]);

        $notification = array('info_update' => 'User update successfully!', 'alert-type' => 'update');
        return redirect()->back()->with($notification);
    }

    public function changePassword(Request $request, $id)
    {
        //----------User Update
        $user = User::findorfail($id);

        if ($request->hasFile("profile_photo_path")) {
            if (File::exists("public/images/profile/".$user->profile_photo_path)) {
                File::delete("public/images/profile/".$user->profile_photo_path);
            }
            //get filename with extension
            $filenamewithextension = $request->file('profile_photo_path')->getClientOriginalName();
            //get filename without extension
            $filename = pathinfo($filenamewithextension, PATHINFO_FILENAME);
            //get file extension
            $extension = $request->file('profile_photo_path')->getClientOriginalExtension();
            //filename to store
            $filenametostore = $filename.'_'.time().'.'.$extension;
            //Upload File
            $request->file('profile_photo_path')->move('public/images/profile/', $filenametostore); //--Upload Location
            // $request->file('profile_image')->storeAs('public/profile_images', $filenametostore);
            //Resize image here
            $thumbnailpath = public_path('images/profile/'.$filenametostore); //--Get File Location
            // $thumbnailpath = public_path('storage/images/profile/'.$filenametostore);
            $img = Image::make($thumbnailpath)->resize(1200, 850, function($constraint) {
                $constraint->aspectRatio();
            });
            $img->save($thumbnailpath);

            //---Data Save
            $user->profile_photo_path = $filenametostore;
        }

        if ($request->has('password') && $request->filled('password')) {
            $validator = Validator::make($request->all(), [
                'current_password' => 'required',
                'password' => 'required|min:8',
            ]);

            if ($validator->fails()) {
                $notification = array('messege' => 'The validator failed.', 'alert-type' => 'fail');
                return back()->with($notification)->withErrors($validator)->withInput();
            }

            if (Hash::check($request->current_password, $user->password)) {
                $user->name = $request->name;
                $user->password = Hash::make($request->password);
                $user->save();

                $notification = array('messege' => 'User update successfully!', 'alert-type' => 'update');
                return redirect()->back()->with($notification);
            } else {
                $notification = array('messege' => 'The current password is incorrect.', 'alert-type' => 'fail');
                $current_password = array('current_password' => 'The current password is incorrect.');
                return back()->with($notification)->withErrors($current_password)->withInput();
            }
        } else {
            $user->name = $request->name;
            $user->save();

            $notification = array('messege' => 'User update successfully!', 'alert-type' => 'update');
            return redirect()->back()->with($notification);
        }
    }

    /**________________________________________________________________________
     * Member Edit
     * ________________________________________________________________________
     */
    function member_edit($id){
        $user = User::findOrFail($id);
        $infoPersonal = $user->infoPersonal;
        $infoChildDetails = method_exists($user, 'infoChildDetails') ? $user->infoChildDetails : null;
        $infoAcademic = method_exists($user, 'infoAcademic') ? $user->infoAcademic : null;
        $infoCompany = $user->infoCompany;
        $infoStudent = method_exists($user, 'infoStudent') ? $user->infoStudent : null;
        $infoOther = $user->infoOther;
        $infoDocument = $user->infoDocument;

        $qualification = MastQualification::where('is_delete', 0)->where('status', 1)->get();
        return view('profile.edit', compact('user','infoPersonal','infoChildDetails','infoAcademic','infoCompany','infoStudent','infoOther','infoDocument', 'qualification'));
    }

    function member_update(Request $request, $id){
        DB::transaction(function () use ($request, $id) {
            //--User
            $user = User::findOrFail($id);
            $infoAcademicRel = method_exists($user, 'infoAcademic') ? $user->infoAcademic : null;
            $infoStudentRel = method_exists($user, 'infoStudent') ? $user->infoStudent : null;

            $infoPersonal = $user->infoPersonal ?? new InfoPersonal();
            $this->fillModelSafely($infoPersonal, [
                'memebrNID' => $this->requestValue($request, ['memebrNID', 'nid_no']),
                'memebrDOB' => $this->requestValue($request, ['memebrDOB', 'dob']),
                'memebrFatherName' => $this->requestValue($request, ['memebrFatherName', 'father_name']),
                'memebrMotherName' => $this->requestValue($request, ['memebrMotherName', 'mother_name']),
                'memebrGender' => $this->requestValue($request, ['memebrGender', 'gender']),
                'memebrBloodGroup' => $this->requestValue($request, ['memebrBloodGroup', 'blood_group']),
                'present_address' => $request->present_address,
                'parmanent_address' => $request->parmanent_address,
                'marrital_status' => $request->marrital_status,
                'memebrLifePartner' => $this->requestValue($request, ['memebrLifePartner', 'spouse']),
                'spouse_dob' => $request->spouse_dob,
                'number_child' => $request->number_child,
                'em_name' => $request->em_name,
                'em_phone' => $request->em_phone,
                'em_rleation' => $request->em_rleation,
                'memberPhoneNo' => $this->requestValue($request, ['memberPhoneNo', 'contact_number', 'phone_number']),
                'memberEmail' => $user->email,
                'status' => 1,
                'member_id' => $user->id,
            ]);
            $infoPersonal->save();

            if (class_exists('App\\Models\\Member\\InfoAcademic')) {
                $institute = $this->requestValue($request, ['institute']);
                if (!is_null($infoAcademicRel) || !is_null($institute)) {
                    if (is_null($infoAcademicRel)) {
                        $request->validate([
                            'mast_qualification_id' => 'required',
                        ]);
                    }

                    $infoAcademic = $infoAcademicRel ?? new InfoAcademic();
                    $this->fillModelSafely($infoAcademic, [
                        'institute' => $institute,
                        'mast_qualification_id' => $this->requestValue($request, ['mast_qualification_id']),
                        'subject' => $this->requestValue($request, ['subject']),
                        'passing_year' => $this->requestValue($request, ['passing_year']),
                        'other_qualification' => $this->requestValue($request, ['other_qualification']),
                        'status' => 1,
                        'member_id' => $user->id,
                    ]);
                    $infoAcademic->save();
                }
            }

            $companyName = $this->requestValue($request, ['companyName', 'company_name']);
            $studentInstitute = $this->requestValue($request, ['student_institute']);
            if ((!is_null($companyName) && is_null($studentInstitute)) || !is_null($user->infoCompany)) {
                $infoCompany = $user->infoCompany ?? new InfoCompany();
                $this->fillModelSafely($infoCompany, [
                    'companyName' => $companyName,
                    'contactCompanyEmail' => $this->requestValue($request, ['contactCompanyEmail', 'company_email']),
                    'contactCompanyNumber' => $this->requestValue($request, ['contactCompanyNumber', 'company_phone']),
                    'addressOrganization' => $this->requestValue($request, ['addressOrganization', 'address']),
                    'designation' => $this->requestValue($request, ['designation']),
                    'web_url' => $this->requestValue($request, ['web_url']),
                    'status' => 1,
                    'member_id' => $user->id,
                ]);
                $infoCompany->save();
            }

            if (class_exists('App\\Models\\Member\\InfoStudent')) {
                if ((!is_null($studentInstitute) && is_null($companyName) && is_null($infoStudentRel)) || !is_null($infoStudentRel)) {
                    $infoStudent = $infoStudentRel ?? new InfoStudent();
                    $this->fillModelSafely($infoStudent, [
                        'student_institute' => $studentInstitute,
                        'semester' => $this->requestValue($request, ['semester']),
                        'head_faculty_name' => $this->requestValue($request, ['head_faculty_name']),
                        'head_faculty_number' => $this->requestValue($request, ['head_faculty_number']),
                        'status' => 1,
                        'member_id' => $user->id,
                    ]);
                    $infoStudent->save();
                }
            }

            $infoOther = $user->infoOther ?? new InfoOther();
            $this->fillModelSafely($infoOther, [
                'about_me' => $this->requestValue($request, ['about_me']),
                'nick_name' => $this->requestValue($request, ['nick_name']),
                'phone_number' => $this->requestValue($request, ['phone_number', 'memberPhoneNo', 'contact_number']),
                'cover_photo' => $this->requestValue($request, ['cover_photo']),
                'favorite' => $this->requestValue($request, ['favorite']),
                'facebook_url' => $this->requestValue($request, ['facebook_url']),
                'youtube_url' => $this->requestValue($request, ['youtube_url']),
                'instagram_url' => $this->requestValue($request, ['instagram_url']),
                'twitter_url' => $this->requestValue($request, ['twitter_url']),
                'linkedin_url' => $this->requestValue($request, ['linkedin_url']),
                'whatsapp_url' => $this->requestValue($request, ['whatsapp_url']),
                'telegram_url' => $this->requestValue($request, ['telegram_url']),
                'snapchat_url' => $this->requestValue($request, ['snapchat_url']),
                'tiktok_url' => $this->requestValue($request, ['tiktok_url']),
                'wechat_url' => $this->requestValue($request, ['wechat_url']),
                'discord_url' => $this->requestValue($request, ['discord_url']),
                'status' => 1,
                'member_id' => $user->id,
            ]);
            $infoOther->save();

            $userId = $user->id;
            $infoDocument = $user->infoDocument ?? new InfoDocument();

            $this->setUploadedDocument($infoDocument, $request, 'trade_licence', ['trade_licence', 'fileTradeLicense'], 'trade', $userId);
            $this->setUploadedDocument($infoDocument, $request, 'tin_certificate', ['tin_certificate', 'fileTaxCertificate'], 'tin', $userId);
            $this->setUploadedDocument($infoDocument, $request, 'nid_photo_copy', ['nid_photo_copy', 'fileMemberNID'], 'nid', $userId);
            $this->setUploadedDocument($infoDocument, $request, 'passport_photo', ['passport_photo', 'fileApplicantPhoto'], 'passport', $userId);
            $this->setUploadedDocument($infoDocument, $request, 'edu_certificate', ['edu_certificate', 'fileEducationCertificate'], 'edu', $userId);
            $this->setUploadedDocument($infoDocument, $request, 'experience_certificate', ['experience_certificate'], 'experience', $userId);
            $this->setUploadedDocument($infoDocument, $request, 'stu_id_copy', ['stu_id_copy'], 'stu', $userId);
            $this->setUploadedDocument($infoDocument, $request, 'recoment_letter', ['recoment_letter'], 'recommend', $userId);

            $this->fillModelSafely($infoDocument, [
                'status' => 1,
                'member_id' => $userId,
            ]);
            $infoDocument->save();

        });

        $notification = array('messege' => 'information_edit successfully!', 'alert-type' => 'update');
        return redirect()->back()->with($notification);
    }

    private function uploadMemberDocument(Request $request, $fieldName, $subfolder, $userId, $oldFilePath = null)
    {
        if (!$request->hasFile($fieldName)) {
            return $oldFilePath;
        }

        if ($oldFilePath && File::exists($oldFilePath)) {
            File::delete($oldFilePath);
        }

        $uploadedFile = $request->file($fieldName);
        $extension = $uploadedFile->getClientOriginalExtension();
        $filenameToStore = strtoupper($fieldName) . '_' . time() . '_' . uniqid() . '.' . $extension;

        $folderPath = public_path("document/member/{$userId}/{$subfolder}");

        if (!File::exists($folderPath)) {
            File::makeDirectory($folderPath, 0777, true);
        }

        $uploadedFile->move($folderPath, $filenameToStore);

        return "{$folderPath}/{$filenameToStore}";
    }

    private function fillModelSafely(Model $model, array $values)
    {
        $fillable = array_flip($model->getFillable());

        foreach ($values as $column => $value) {
            if (isset($fillable[$column]) && Schema::hasColumn($model->getTable(), $column)) {
                $model->{$column} = $value;
            }
        }
    }

    private function requestValue(Request $request, array $keys)
    {
        foreach ($keys as $key) {
            if ($request->exists($key)) {
                return $request->input($key);
            }
        }

        return null;
    }

    private function setUploadedDocument(InfoDocument $infoDocument, Request $request, $requestField, array $candidateColumns, $subfolder, $userId)
    {
        if (!$request->hasFile($requestField)) {
            return;
        }

        $targetColumn = null;
        foreach ($candidateColumns as $column) {
            if (Schema::hasColumn($infoDocument->getTable(), $column)) {
                $targetColumn = $column;
                break;
            }
        }

        if (is_null($targetColumn)) {
            return;
        }

        $oldFilePath = $infoDocument->{$targetColumn} ?? null;
        $infoDocument->{$targetColumn} = $this->uploadMemberDocument($request, $requestField, $subfolder, $userId, $oldFilePath);
    }
}

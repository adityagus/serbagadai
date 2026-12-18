<?php

namespace App\Http\Controllers\BackEnd;

use App\Models\Config;
use App\Models\Pages;
use App\Util\Constant;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\Storage;
use Validator;
use Response;
use Input;

class HomeController extends BackEndController
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        parent::__construct();
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $data['sidebar'] = 'home';
        $data['config'] = Config::find(1);
        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();
        $content = new \stdClass();
        if(!empty($home)) $content = json_decode($home->content);
        $data['content'] = $content;
        if(empty($content->hero_sliders)) $content->hero_sliders = [];
        if(empty($content->why_us)) $content->why_us = [];
        if(empty($content->product_sliders)) $content->product_sliders = [];
        if(empty($content->testimony_sliders)) $content->testimony_sliders = [];
        if(empty($content->benefits)) $content->benefits = [];
        return view('backend.pages.home.index',$data);
    }

    public function heroSave(Request $request)
    {
        $validate_rule = Pages::HOME_HERO_VALIDATION;
        $validation = Validator::make($request->all(),$validate_rule);

        if($validation->fails()){
            $data['status'] = false;
            $data['message'] = 'Periksa Data Kembali!';
            $data['error'] = $validation->errors();

            return response()->json($data);
        }

        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();

        if(!empty($home)) $content = json_decode($home->content);

        foreach ($validate_rule as $key => $value){
            $content->$key = $request->$key;
        }

        $hero_background_image = $content->hero_background;

        if ($request->hasFile('hero_background')) {
            $hero_background = $request->file('hero_background');
            if(!empty($hero_background_image) && Storage::disk('public')->exists($hero_background_image)){
                Storage::disk('public')->delete($hero_background_image);
            }
            $hero_background_image = $hero_background->store('home/hero','public');
        }
        $content->hero_background = $hero_background_image;

        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data berhasil disimpan'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data Gagal simpan, coba lagi'));
        }
    }

    public function heroSliderSave (Request $request)
    {
        $validate_rule = array();
        $validate_rule['title'.$request->id] = 'required';
        $validate_rule['priority'.$request->id] = 'required';
        $validate_rule['link'.$request->id] = 'required';
        if(empty($request->id)){
            $validate_rule['image'.$request->id] = 'required|image';
        }

        $validation = Validator::make($request->all(),$validate_rule);

        if($validation->fails()){
            $data['status'] = false;
            $data['message'] = 'Periksa Data Kembali!';
            $data['error'] = $validation->errors();
            return response()->json($data);
        }

        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();
        if(!empty($home)) $content = json_decode($home->content);
        $sliders = !empty($content->hero_sliders) ? $content->hero_sliders : [];

        $sliderImage = 'home/hero/slider/default.png';

        if ($request->hasFile('image'.$request->id)) {
            $image = $request->file('image'.$request->id);
            $sliderImage = $image->store('home/hero/slider','public');
        }

        if($request->id == 0){
            $sliders[] = (object)[
                'title' => $request->post('title'.$request->id),
                'priority' => $request->post('priority'.$request->id),
                'link' => $request->post('link'.$request->id),
                'image' => $sliderImage,
            ];
        }else{
            $id = $request->id - 1;
            $sliderImage = $sliders[$id]->image;
            if ($request->hasFile('image'.$request->id)) {
                $image = $request->file('image'.$request->id);
                if(!empty($sliderImage) && file_exists('storage/'.$sliderImage)){
                    unlink('storage/'.$sliderImage);
                }
                $sliderImage = $image->store('home/hero/slider','public');
            }

            $sliders[$id] = (object)[
                'title' => $request->post('title'.$request->id),
                'priority' => $request->post('priority'.$request->id),
                'link' => $request->post('link'.$request->id),
                'image' => $sliderImage,
            ];
        }

         usort($sliders, function($a, $b) {
             if ($a->priority == $b->priority) {
                 return 0;
             }
             return ($a->priority < $b->priority) ? -1 : 1;
         });

        $content->hero_sliders = $sliders;
        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data slider berhasil disimpan'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data slider Gagal simpan, coba lagi'));
        }
    }

    public function heroSliderDelete(Request $request){
        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();

        if(!empty($home)) $content = json_decode($home->content);
        $request->id = $request->id - 1;
        $sliders = $content->hero_sliders;
        if(!empty($sliders[$request->id]->image) && file_exists('storage/'.$sliders[$request->id]->image)){
            unlink('storage/'.$sliders[$request->id]->image);
        }
        array_splice($sliders, $request->id,1);

        $content->hero_sliders = $sliders;
        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data slider berhasil dihapus'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data slider Gagal hapus, coba lagi'));
        }
    }

    public function aboutSave(Request $request)
    {
        $validate_rule = Pages::HOME_ABOUT_VALIDATION;
        $validation = Validator::make($request->all(),$validate_rule);

        if($validation->fails()){
            $data['status'] = false;
            $data['message'] = 'Periksa Data Kembali!';
            $data['error'] = $validation->errors();

            return response()->json($data);
        }

        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();

        if(!empty($home)) $content = json_decode($home->content);

        foreach ($validate_rule as $key => $value){
            $content->$key = $request->post($key);
        }

        $about_image = @$content->about_image;

        if ($request->hasFile('about_image')) {
            $about_image_file = $request->file('about_image');
            if(!empty($about_image) && Storage::disk('public')->exists($about_image)){
                Storage::disk('public')->delete($about_image);
            }
            $about_image = $about_image_file->store('home/about','public');
        }
        $content->about_image = $about_image;

        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data berhasil disimpan'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data Gagal simpan, coba lagi'));
        }
    }

    public function productSave(Request $request)
    {
        $validate_rule = Pages::HOME_PRODUCT_VALIDATION;
        $validation = Validator::make($request->all(),$validate_rule);

        if($validation->fails()){
            $data['status'] = false;
            $data['message'] = 'Periksa Data Kembali!';
            $data['error'] = $validation->errors();

            return response()->json($data);
        }

        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();

        if(!empty($home)) $content = json_decode($home->content);

        foreach ($validate_rule as $key => $value){
            $content->$key = $request->post($key);
        }

        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data berhasil disimpan'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data Gagal simpan, coba lagi'));
        }
    }

    public function productSliderSave(Request $request)
    {
        $validate_rule = array();
        $validate_rule['title'.$request->id] = 'required';
        $validate_rule['priority'.$request->id] = 'required';
        if ($request->hasFile('image'.$request->id)) {
            $validate_rule['image'.$request->id] = 'image|max:2048';
        }

        $validation = Validator::make($request->all(),$validate_rule);

        if($validation->fails()){
            $data['status'] = false;
            $data['message'] = 'Periksa Data Kembali!';
            $data['error'] = $validation->errors();
            return response()->json($data);
        }

        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();
        if(!empty($home)) $content = json_decode($home->content);
        $sliders = !empty($content->product_sliders) ? $content->product_sliders : [];

        $imagePath = '';
        if ($request->id > 0) {
            $existingId = $request->id - 1;
            if (!empty($sliders[$existingId]->image)) {
                $imagePath = $sliders[$existingId]->image;
            }
        }

        if ($request->hasFile('image'.$request->id)) {
            $imageFile = $request->file('image'.$request->id);
            if (!empty($imagePath) && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $imageFile->store('home/product', 'public');
        }

        $item = (object)[
            'title' => $request->post('title'.$request->id),
            'link' => $request->post('link'.$request->id) ?: route('simulasi'),
            'priority' => (int) $request->post('priority'.$request->id),
            'image' => $imagePath,
        ];

        if($request->id == 0){
            $sliders[] = $item;
        }else{
            $id = $request->id - 1;
            $sliders[$id] = $item;
        }

        usort($sliders, function($a, $b) {
            if ($a->priority == $b->priority) {
                return 0;
            }
            return ($a->priority < $b->priority) ? -1 : 1;
        });

        $content->product_sliders = $sliders;
        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data slider produk berhasil disimpan'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data slider produk Gagal simpan, coba lagi'));
        }
    }

    public function productSliderDelete(Request $request){
        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();

        if(!empty($home)) $content = json_decode($home->content);
        $request->id = $request->id - 1;
        $sliders = !empty($content->product_sliders) ? $content->product_sliders : [];
        if (!empty($sliders[$request->id]->image) && Storage::disk('public')->exists($sliders[$request->id]->image)) {
            Storage::disk('public')->delete($sliders[$request->id]->image);
        }
        array_splice($sliders, $request->id,1);
        $content->product_sliders = $sliders;
        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data slider produk berhasil dihapus'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data slider produk Gagal hapus, coba lagi'));
        }
    }

    public function whyUsSave (Request $request)
    {
        $validate_rule = array();
        $validate_rule['title'.$request->id] = 'required';
        $validate_rule['priority'.$request->id] = 'required';
        $validate_rule['description'.$request->id] = 'required';
        if(empty($request->id)){
            $validate_rule['image'.$request->id] = 'required|image';
        }

        $validation = Validator::make($request->all(),$validate_rule);

        if($validation->fails()){
            $data['status'] = false;
            $data['message'] = 'Periksa Data Kembali!';
            $data['error'] = $validation->errors();
            return response()->json($data);
        }

        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();
        if(!empty($home)) $content = json_decode($home->content);
        $sliders = !empty($content->why_us) ? $content->why_us : [];

        $sliderImage = 'home/why_us/default.png';

        if ($request->hasFile('image'.$request->id)) {
            $image = $request->file('image'.$request->id);
            $sliderImage = $image->store('home/why_us','public');
        }

        if($request->id == 0){
            $sliders[] = (object)[
                'title' => $request->post('title'.$request->id),
                'priority' => $request->post('priority'.$request->id),
                'description' => $request->post('description'.$request->id),
                'image' => $sliderImage,
            ];
        }else{
            $id = $request->id - 1;
            $sliderImage = $sliders[$id]->image;
            if ($request->hasFile('image'.$request->id)) {
                $image = $request->file('image'.$request->id);
                if(!empty($sliderImage) && file_exists('storage/'.$sliderImage)){
                    unlink('storage/'.$sliderImage);
                }
                $sliderImage = $image->store('home/why_us','public');
            }

            $sliders[$id] = (object)[
                'title' => $request->post('title'.$request->id),
                'priority' => $request->post('priority'.$request->id),
                'description' => $request->post('description'.$request->id),
                'image' => $sliderImage,
            ];
        }

        usort($sliders, function($a, $b) {
            if ($a->priority == $b->priority) {
                return 0;
            }
            return ($a->priority < $b->priority) ? -1 : 1;
        });

        $content->why_us = $sliders;
        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data berhasil disimpan'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data Gagal simpan, coba lagi'));
        }
    }

    public function whyUsDelete(Request $request){
        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();

        if(!empty($home)) $content = json_decode($home->content);
        $request->id = $request->id - 1;
        $sliders = $content->why_us;
        if(!empty($sliders[$request->id]->image) && file_exists('storage/'.$sliders[$request->id]->image)){
            unlink('storage/'.$sliders[$request->id]->image);
        }
        array_splice($sliders, $request->id,1);

        $content->why_us = $sliders;
        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data berhasil dihapus'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data Gagal hapus, coba lagi'));
        }
    }

    public function testimonySave(Request $request)
    {
        $validate_rule = Pages::HOME_TESTIMONY_VALIDATION;
        $validation = Validator::make($request->all(),$validate_rule);

        if($validation->fails()){
            $data['status'] = false;
            $data['message'] = 'Periksa Data Kembali!';
            $data['error'] = $validation->errors();

            return response()->json($data);
        }

        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();

        if(!empty($home)) $content = json_decode($home->content);

        foreach ($validate_rule as $key => $value){
            $content->$key = $request->$key;
        }

        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data berhasil disimpan'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data Gagal simpan, coba lagi'));
        }
    }

    public function testimonySliderSave (Request $request)
    {
        $validate_rule = array();
        $validate_rule['title'.$request->id] = 'required';
        $validate_rule['role'.$request->id] = 'required';
        $validate_rule['star'.$request->id] = 'required';
        $validate_rule['content'.$request->id] = 'required';
        $validate_rule['priority'.$request->id] = 'required';
        if ($request->hasFile('image'.$request->id)) {
            $validate_rule['image'.$request->id] = 'image|max:2048';
        }

        $validation = Validator::make($request->all(),$validate_rule);

        if($validation->fails()){
            $data['status'] = false;
            $data['message'] = 'Periksa Data Kembali!';
            $data['error'] = $validation->errors();
            return response()->json($data);
        }

        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();
        if(!empty($home)) $content = json_decode($home->content);
        $sliders = !empty($content->testimony_sliders) ? $content->testimony_sliders : [];

        $imagePath = '';
        if ($request->id > 0) {
            $existingId = $request->id - 1;
            if (!empty($sliders[$existingId]->image)) {
                $imagePath = $sliders[$existingId]->image;
            }
        }

        if ($request->hasFile('image'.$request->id)) {
            $imageFile = $request->file('image'.$request->id);
            if (!empty($imagePath) && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $imageFile->store('home/testimony', 'public');
        }

        $item = (object)[
            'title' => $request->post('title'.$request->id),
            'role' => $request->post('role'.$request->id),
            'star' => $request->post('star'.$request->id),
            'content' => $request->post('content'.$request->id),
            'priority' => $request->post('priority'.$request->id),
            'image' => $imagePath,
        ];

        if($request->id == 0){
            $sliders[] = $item;
        }else{
            $id = $request->id - 1;
            $sliders[$id] = $item;
        }

        usort($sliders, function($a, $b) {
            if ($a->priority == $b->priority) {
                return 0;
            }
            return ($a->priority < $b->priority) ? -1 : 1;
        });

        $content->testimony_sliders = $sliders;
        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data testimoni berhasil disimpan'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data testimoni Gagal simpan, coba lagi'));
        }
    }

    public function testimonySliderDelete(Request $request){
        $home = Pages::where('types',Constant::PAGES_TYPES_HOME)->first();

        if(!empty($home)) $content = json_decode($home->content);
        $request->id = $request->id - 1;
        $sliders = $content->testimony_sliders;
        if (!empty($sliders[$request->id]->image) && Storage::disk('public')->exists($sliders[$request->id]->image)) {
            Storage::disk('public')->delete($sliders[$request->id]->image);
        }
        array_splice($sliders, $request->id,1);
        $content->testimony_sliders = $sliders;
        $home->content = json_encode($content);

        if($home->save()){
            return Response::json(array('status'=>true,'message'=>'Data testimoni berhasil dihapus'));
        }else{
            return Response::json(array('status'=>false,'message'=>'Data testimoni Gagal hapus, coba lagi'));
        }
    }

    public function benefitSave(Request $request)
    {
        $validate_rule = Pages::HOME_BENEFIT_VALIDATION;
        $validation = Validator::make($request->all(), $validate_rule);

        if ($validation->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Periksa Data Kembali!',
                'error' => $validation->errors(),
            ]);
        }

        $home = Pages::where('types', Constant::PAGES_TYPES_HOME)->first();
        if (empty($home)) {
            $home = new Pages();
            $home->types = Constant::PAGES_TYPES_HOME;
        }

        $content = !empty($home->content) ? json_decode($home->content) : new \stdClass();
        if (!is_object($content)) {
            $content = new \stdClass();
        }

        foreach ($validate_rule as $key => $value) {
            $content->$key = $request->post($key);
        }

        $home->content = json_encode($content);

        if ($home->save()) {
            return Response::json(['status' => true, 'message' => 'Header keuntungan berhasil disimpan']);
        }

        return Response::json(['status' => false, 'message' => 'Data gagal disimpan, coba lagi']);
    }

    public function benefitItemSave(Request $request)
    {
        $id = (int) $request->id;
        $validate_rule = [
            'title' . $id => 'required|max:80',
            'description' . $id => 'required',
            'icon' . $id => 'required',
            'color' . $id => 'required',
            'priority' . $id => 'required|integer|min:1',
        ];

        $validation = Validator::make($request->all(), $validate_rule);

        if ($validation->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Periksa Data Kembali!',
                'error' => $validation->errors(),
            ]);
        }

        $home = Pages::where('types', Constant::PAGES_TYPES_HOME)->first();
        if (empty($home)) {
            $home = new Pages();
            $home->types = Constant::PAGES_TYPES_HOME;
        }

        $content = !empty($home->content) ? json_decode($home->content) : new \stdClass();
        if (!is_object($content)) {
            $content = new \stdClass();
        }

        $benefits = !empty($content->benefits) && is_array($content->benefits) ? $content->benefits : [];

        $item = (object) [
            'title' => $request->post('title' . $id),
            'description' => $request->post('description' . $id),
            'icon' => $request->post('icon' . $id),
            'color' => $request->post('color' . $id),
            'priority' => (int) $request->post('priority' . $id),
        ];

        if ($id === 0) {
            $benefits[] = $item;
        } else {
            $index = $id - 1;
            if (!isset($benefits[$index])) {
                return Response::json(['status' => false, 'message' => 'Data keuntungan tidak ditemukan']);
            }
            $benefits[$index] = $item;
        }

        usort($benefits, function ($a, $b) {
            $pa = (int) ($a->priority ?? 0);
            $pb = (int) ($b->priority ?? 0);
            return $pa <=> $pb;
        });

        $content->benefits = $benefits;
        $home->content = json_encode($content);

        if ($home->save()) {
            return Response::json(['status' => true, 'message' => 'Data keuntungan berhasil disimpan']);
        }

        return Response::json(['status' => false, 'message' => 'Data keuntungan gagal disimpan, coba lagi']);
    }

    public function benefitItemDelete(Request $request)
    {
        $home = Pages::where('types', Constant::PAGES_TYPES_HOME)->first();
        if (empty($home)) {
            return Response::json(['status' => false, 'message' => 'Data tidak ditemukan']);
        }

        $content = json_decode($home->content);
        $index = (int) $request->id - 1;
        $benefits = !empty($content->benefits) && is_array($content->benefits) ? $content->benefits : [];

        if (!isset($benefits[$index])) {
            return Response::json(['status' => false, 'message' => 'Data keuntungan tidak ditemukan']);
        }

        array_splice($benefits, $index, 1);
        $content->benefits = $benefits;
        $home->content = json_encode($content);

        if ($home->save()) {
            return Response::json(['status' => true, 'message' => 'Data keuntungan berhasil dihapus']);
        }

        return Response::json(['status' => false, 'message' => 'Data keuntungan gagal dihapus, coba lagi']);
    }
}

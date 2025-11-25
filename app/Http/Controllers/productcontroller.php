<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class productcontroller extends Controller
{
    private function generateproductid(){
        $latestProduct = product::orderBy('created_at','desc')->first();
        if(!$latestProduct){
            return 'PROD001';
        }

        $latestNumber = intval(substr($latestProduct->product_id,4));
        $nextIdNumber = $latestNumber + 1;
        
        return 'PROD' . str_pad($nextIdNumber,3,'0',STR_PAD_LEFT);
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = product::query()
        ->when($search,function ($query,$search){
            $query->where('name','like',"%{$search}%")
            ->orWhere('cat','like',"%{$search}%");
        }) 
        ->orderBy('created_at','desc')
        ->get();       
        return view('home',compact('products','search'));
    }

    public function manage_product(Request $request)
    {
        $search = $request->input('search');

        $products = product::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('products', compact('products', 'search'));
    }

    public function product_create()
    {
        $newProductId = $this->generateproductid();
        return view('add_product',compact('newProductId'));
       
    }
    // show edit form
    public function product_edit($product_id)
    {
        $product = product::where('product_id', $product_id)->firstOrFail();
        return view('edit_product', compact('product'));
    }


    public function product_save(Request $request)
    {
        //Validate input
        $request->validate([
            'product_id'=>'required|string|max:15',
            'name'=>'required|string|max:255',
            'cat'=>'required|string|max:255',
            'qty'=>'required|integer|min:0',
            'price'=>'required|numeric|min:0',
            'picture_id'=>'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        //Handle picture upload
        $fileName = null;
        $filePath = null;
        if($request->hasFile('picture_id')){
            $file = $request->file('picture_id');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = 'product_image/' . $fileName;
            $file->storeAs('product_image', $fileName,'public');
        }

        //Save to database
        product::create([
            'product_id' => $request->product_id,
            'name' => $request->name,
            'cat' => $request->cat,
            'qty' => $request->qty,
            'price' => $request->price,
            'picture_id' => $filePath,
        ]);

        return redirect()->route('product.list')->with('success','product added successfully');
    }

    // (product_edit already defined above)

    public function product_update(Request $request, $product_id)
    { 
        // Find the product
        $product = product::where('product_id', $product_id)->firstOrFail();

        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'cat' => 'required|string|max:255',
            'qty' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'picture_id' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        // Handle picture upload if new picture is provided
        if($request->hasFile('picture_id')){
            // Delete old picture if exists
            if($product->picture_id && Storage::disk('public')->exists($product->picture_id)) {
                Storage::disk('public')->delete($product->picture_id);
            }

            // Store new picture
            $file = $request->file('picture_id');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = 'product_image/' . $fileName;
            $file->storeAs('product_image', $fileName, 'public');

            // Update picture path on the model
            $product->picture_id = $filePath;
        }

        // Update other fields
        $product->update([
            'name'=>$request->name,
            'cat'=>$request->cat,
            'qty'=>$request->qty,
            'price'=>$request->price,
            'picture_id'=>$product->picture_id,
        ]);

        return redirect()->route('product.list')->with('success', 'Product updated successfully!');
    }

    public function product_delete($product_id)
    {
        // Find the product
        $product = product::where('product_id', $product_id)->firstOrFail();

        // Delete the product image if it exists
        if($product->picture_id && Storage::disk('public')->exists($product->picture_id)) {
            Storage::disk('public')->delete($product->picture_id);
        }

        // Delete the product
        $product->delete();

        return redirect()->route('product.list')->with('success', 'Product deleted successfully!');
    }

    public function downloadPDF()
    {
        $products = product::all();

        $pdf = Pdf::loadView('pdf', compact('products'))
            ->setPaper('letter', 'portrait');

        return $pdf->download('Product_List.pdf');
    }
}

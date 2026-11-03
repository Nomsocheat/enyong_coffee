<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CUSTOMER PRODUCT MENU
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $products = Product::with('category')
            ->where('is_available', true)
            ->latest()
            ->get();

        $categories = Category::withCount('products')
            ->get();

        return view('products.index', compact(
            'products',
            'categories'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN PRODUCT LIST
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $products = Product::with('category')
            ->latest()
            ->get();

        return view(
            'admin.products.index',
            compact('products')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $categories = Category::all();

        return view(
            'admin.products.create',
            compact('categories')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'category_id' => [
                'required',
                'exists:categories,id'
            ],

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'price' => [
                'required',
                'numeric',
                'min:0'
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],

            'image_url' => [
                'nullable',
                'url',
                'max:2048'
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | IMAGE UPLOAD
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $validated['image'] =
                $request
                    ->file('image')
                    ->store('products', 'public');

            // បើ Upload រូប
            // មិនប្រើ image_url ទេ

            $validated['image_url'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | IMAGE URL
        |--------------------------------------------------------------------------
        */

        elseif ($request->filled('image_url')) {

            $validated['image_url'] =
                $request->input('image_url');

            // បើប្រើ URL
            // មិនប្រើ uploaded image ទេ

            $validated['image'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | NO IMAGE
        |--------------------------------------------------------------------------
        */

        else {

            $validated['image'] = null;
            $validated['image_url'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | AVAILABLE
        |--------------------------------------------------------------------------
        */

        $validated['is_available'] =
            $request->has('is_available');


        /*
        |--------------------------------------------------------------------------
        | CREATE PRODUCT
        |--------------------------------------------------------------------------
        */

        Product::create($validated);


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'បានបន្ថែមកាហ្វេដោយជោគជ័យ!'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view(
            'admin.products.edit',
            compact(
                'product',
                'categories'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Product $product
    ) {

        $validated = $request->validate([

            'category_id' => [
                'required',
                'exists:categories,id'
            ],

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'price' => [
                'required',
                'numeric',
                'min:0'
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],

            'image_url' => [
                'nullable',
                'url',
                'max:2048'
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | NEW UPLOADED IMAGE
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {


            // លុបរូប Upload ចាស់
            // ប្រសិនបើវាជារូបក្នុង Storage

            if (
                $product->image &&
                !str_starts_with(
                    $product->image,
                    'http://'
                ) &&
                !str_starts_with(
                    $product->image,
                    'https://'
                )
            ) {

                Storage::disk('public')
                    ->delete($product->image);
            }


            // Upload រូបថ្មី

            $validated['image'] =
                $request
                    ->file('image')
                    ->store('products', 'public');


            // លុប URL ចាស់

            $validated['image_url'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | NEW IMAGE URL
        |--------------------------------------------------------------------------
        */

        elseif ($request->filled('image_url')) {


            // បើរូបចាស់ជា Upload
            // លុបចេញពី Storage

            if (
                $product->image &&
                !str_starts_with(
                    $product->image,
                    'http://'
                ) &&
                !str_starts_with(
                    $product->image,
                    'https://'
                )
            ) {

                Storage::disk('public')
                    ->delete($product->image);
            }


            $validated['image_url'] =
                $request->input('image_url');

            $validated['image'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | REMOVE IMAGE
        |--------------------------------------------------------------------------
        */

        elseif ($request->has('remove_image')) {


            if (
                $product->image &&
                !str_starts_with(
                    $product->image,
                    'http://'
                ) &&
                !str_starts_with(
                    $product->image,
                    'https://'
                )
            ) {

                Storage::disk('public')
                    ->delete($product->image);
            }


            $validated['image'] = null;
            $validated['image_url'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | KEEP CURRENT IMAGE
        |--------------------------------------------------------------------------
        */

        else {

            unset($validated['image']);
            unset($validated['image_url']);
        }


        /*
        |--------------------------------------------------------------------------
        | AVAILABLE
        |--------------------------------------------------------------------------
        */

        $validated['is_available'] =
            $request->has('is_available');


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        $product->update($validated);


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'បានកែប្រែកាហ្វេដោយជោគជ័យ!'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(Product $product)
    {

        /*
        |--------------------------------------------------------------------------
        | Delete Uploaded Image
        |--------------------------------------------------------------------------
        */

        if (
            $product->image &&
            !str_starts_with(
                $product->image,
                'http://'
            ) &&
            !str_starts_with(
                $product->image,
                'https://'
            )
        ) {

            Storage::disk('public')
                ->delete($product->image);
        }


        /*
        |--------------------------------------------------------------------------
        | Delete Product
        |--------------------------------------------------------------------------
        */

        $product->delete();


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'បានលុបកាហ្វេដោយជោគជ័យ!'
            );
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function addProduct(Request $request) {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:10|max:100',
            'price' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response->json(['error' => $validator->erros(), 422]);
        }

        $product = new Product();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->save();

        return response()->json([
            'statusCode' => 201,
            'msj' => 'El producto se guardo correctamente',
            'error' => false
        ], 201);
    }

    public function getProducts(){
        $products = Product::all();

        if($products->isEmpty()){
            return response()->json(
             [
               'message' => 'Lista de productos vacia'
             ]
            , 404);
        }

        return response()->json([
            'message' => 'Lista de productos',
            'data' => $products
        ]);
    }

    public function getProductByID(Request $request){
        $product = Product::find($request->idProducto);

        if(!$products){
            return response()->json(
             [
               'message' => 'Producto no encontrado'
             ]
            , 404);
        }

            return response()->json([
            'message' => 'Mostrar producto',
            'data' => $product
        ], 200);
    }

    public function updateProduct(Request $request, $id) {


        $product = Product::find($request->id);


        if(!$products){
            return response()->json(
             [
               'message' => 'Producto no encontrado'
             ]
            , 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|min:10|max:100',
            'price' => 'sometimes|numeric'
        ]);

        if ($validator->fails()) {
            return response->json(['error' => $validator->erros(), 422]);
        }


        $product->name = $request->name;
        $product->price = $request->price;
        $product->update();

        return response()->json([
            'msj' => 'El producto se actualizo correctamente.'
        ], 202);

    }

    public function deleteProductByID($id){
        $product = Product::find($id);

        if(!$products){
            return response()->json(
             [
               'message' => 'Producto no encontrado'
             ]
            , 404);
        }

        $product->delete();

        return response()->json([], 200);

    }

}

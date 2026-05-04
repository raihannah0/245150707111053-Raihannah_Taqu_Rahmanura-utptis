<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private static $products = [
        ['id' => 1, 'name' => 'Blush On', 'price' => 150000, 'stock' => 10],
        ['id' => 2, 'name' => 'Mascara', 'price' => 70000, 'stock' => 50],
        ['id' => 3, 'name' => 'Eyeshadow', 'price' => 67000, 'stock' => 30],
    ];

    private function getNextId()
    {
        $ids = array_column(self::$products, 'id');
        return empty($ids) ? 1 : max($ids) + 1;
    }

    /**
     * @OA\Get(
     *     path="/api/products",
     *     summary="Menampilkan semua produk",
     *     tags={"Products"},
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Product"))
     *     )
     * )
     */
    public function index()
    {
        return response()->json(self::$products);
    }

    /**
     * @OA\Post(
     *     path="/api/products",
     *     summary="Menambah produk baru",
     *     tags={"Products"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","price","stock"},
     *             @OA\Property(property="name", type="string", example="Smartphone"),
     *             @OA\Property(property="price", type="integer", example=3000000),
     *             @OA\Property(property="stock", type="integer", example=15)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Produk berhasil ditambahkan"),
     *     @OA\Response(response=422, description="Validasi error")
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $newProduct = [
            'id' => $this->getNextId(),
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
        ];

        self::$products[] = $newProduct;

        return response()->json($newProduct, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/products/{id}",
     *     summary="Detail produk berdasarkan ID",
     *     tags={"Products"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Berhasil"),
     *     @OA\Response(response=404, description="Produk tidak ditemukan")
     * )
     */
    public function show($id)
    {
        $product = collect(self::$products)->firstWhere('id', (int)$id);

        if (!$product) {
            return response()->json([
                'message' => "Item dengan ID $id tidak Ditemukan"
            ], 404);
        }

        return response()->json($product);
    }

    /**
     * @OA\Put(
     *     path="/api/products/{id}",
     *     summary="Mengubah seluruh data produk",
     *     tags={"Products"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","price","stock"},
     *             @OA\Property(property="name", type="string", example="Laptop Pro"),
     *             @OA\Property(property="price", type="integer", example=15000000),
     *             @OA\Property(property="stock", type="integer", example=8)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Berhasil diupdate"),
     *     @OA\Response(response=404, description="Produk tidak ditemukan")
     * )
     */
    public function update(Request $request, $id)
    {
        $index = array_search((int)$id, array_column(self::$products, 'id'));

        if ($index === false) {
            return response()->json([
                'message' => "Item dengan ID $id tidak Ditemukan"
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        self::$products[$index] = [
            'id' => (int)$id,
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
        ];

        return response()->json(self::$products[$index]);
    }

    /**
     * @OA\Patch(
     *     path="/api/products/{id}",
     *     summary="Mengubah sebagian data produk (contoh: stok)",
     *     tags={"Products"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="stock", type="integer", example=20)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Berhasil diupdate"),
     *     @OA\Response(response=404, description="Produk tidak ditemukan")
     * )
     */
    public function patch(Request $request, $id)
    {
        $index = array_search((int)$id, array_column(self::$products, 'id'));

        if ($index === false) {
            return response()->json([
                'message' => "Item dengan ID $id tidak Ditemukan"
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|integer|min:0',
            'stock' => 'sometimes|integer|min:0',
        ]);

        foreach ($validated as $key => $value) {
            self::$products[$index][$key] = $value;
        }

        return response()->json(self::$products[$index]);
    }

    /**
     * @OA\Delete(
     *     path="/api/products/{id}",
     *     summary="Menghapus produk",
     *     tags={"Products"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Produk berhasil dihapus"),
     *     @OA\Response(response=404, description="Produk tidak ditemukan")
     * )
     */
    public function destroy($id)
    {
        $index = array_search((int)$id, array_column(self::$products, 'id'));

        if ($index === false) {
            return response()->json([
                'message' => "Item dengan ID $id tidak Ditemukan"
            ], 404);
        }

        array_splice(self::$products, $index, 1);

        return response()->json([
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
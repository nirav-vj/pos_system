<?php

namespace App\Services\Sale;

use App\Models\Product;
use App\Models\SaleItem;
use App\Repositories\Sale\SaleRepository;
use Illuminate\Support\Facades\DB;

class SaleService
{
    protected $saleRepository;

    public function __construct(SaleRepository $saleRepository)
    {
        $this->saleRepository = $saleRepository;
    }

    public function getAll()
    {
        return $this->saleRepository->getAll();
    }

    public function findById($id)
    {
        return $this->saleRepository->findById($id);
    }

    public function store($request)
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();

            // Invoice
            $data['invoice_no'] = 'SALE-' . rand(100000, 999999);

            // Create Sale
            $sale = $this->saleRepository->store([
                'invoice_no' => $data['invoice_no'],
                'customer_id' => $data['customer_id'],
                'sale_date' => $data['sale_date'],
                'subtotal' => $data['subtotal'],
                'discount' => $data['discount'] ?? 0,
                'tax' => $data['tax'] ?? 0,
                'total' => $data['total'],
                'paid_amount' => $data['paid_amount'],
                'due_amount' => $data['due_amount'],
                'payment_status' => $data['payment_status'],
                'note' => $data['note'] ?? null,
            ]);

            // Sale Items
            foreach ($request->product_id as $key => $productId) {
                $product = Product::findOrFail($productId);

                $quantity = $request->quantity[$key];

                // Check Stock
                if ($product->current_stock < $quantity) {
                    throw new \Exception(
                        $product->name . ' stock not available'
                    );
                }

                // Create Sale Item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $request->price[$key],
                    'subtotal' => $request->subtotal_item[$key],
                ]);

                // Decrease Stock
                $product->decrement(
                    'current_stock',
                    $quantity
                );
            }

            DB::commit();

            return $sale;
        } catch (\Exception $e) {
            DB::rollback();

            throw $e;
        }
    }

    public function update($request, $id)
    {
        DB::beginTransaction();

        try {
            $sale = $this->saleRepository->findById($id);
            $data = $request->validated();

            // Revert old stock impacts
            foreach ($sale->items as $item) {
                $product = Product::findOrFail($item->product_id);
                $product->increment('current_stock', $item->quantity);
            }

            // Delete old items
            $sale->items()->delete();

            // Update Sale
            $this->saleRepository->update($id, [
                'customer_id' => $data['customer_id'],
                'sale_date' => $data['sale_date'],
                'subtotal' => $data['subtotal'],
                'discount' => $data['discount'] ?? 0,
                'tax' => $data['tax'] ?? 0,
                'total' => $data['total'],
                'paid_amount' => $data['paid_amount'],
                'due_amount' => $data['due_amount'],
                'payment_status' => $data['payment_status'],
                'note' => $data['note'] ?? null,
            ]);

            // Create New Items and Apply Stock
            foreach ($request->product_id as $key => $productId) {
                $product = Product::findOrFail($productId);
                $quantity = $request->quantity[$key];

                // Check Stock
                if ($product->current_stock < $quantity) {
                    throw new \Exception($product->name . ' stock not available');
                }

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $request->price[$key],
                    'subtotal' => $request->subtotal_item[$key],
                ]);

                // Decrease Stock
                $product->decrement('current_stock', $quantity);
            }

            DB::commit();

            return $sale;
        } catch (\Exception $e) {
            DB::rollback();

            throw $e;
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();

        try {
            $sale = $this->saleRepository->findById($id);

            // Restore Stock
            foreach ($sale->items as $item) {
                $product = Product::findOrFail($item->product_id);

                $product->increment(
                    'current_stock',
                    $item->quantity
                );
            }

            // Delete Sale
            $this->saleRepository->delete($id);

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollback();

            throw $e;
        }
    }
}

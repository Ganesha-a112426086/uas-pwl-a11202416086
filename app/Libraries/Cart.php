<?php

namespace App\Libraries;

class Cart
{
    protected $session;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        if (!$this->session->has('cart')) {
            $this->session->set('cart', []);
        }
    }

    // Menambah item ke keranjang belanja
    public function insert($item)
    {
        $cart = $this->session->get('cart');
        $id = $item['id'];
        
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $item['qty'];
            $cart[$id]['subtotal'] = $cart[$id]['qty'] * $cart[$id]['price'];
        } else {
            $cart[$id] = [
                'id'       => $id,
                'name'     => $item['name'],
                'price'    => $item['price'],
                'qty'      => $item['qty'],
                'foto'     => $item['foto'] ?? 'default.jpg',
                'subtotal' => $item['qty'] * $item['price']
            ];
        }
        
        $this->session->set('cart', $cart);
        return true;
    }

    // Mengubah quantity barang/layanan yang dipesan
    public function update($id, $qty)
    {
        $cart = $this->session->get('cart');
        if (isset($cart[$id])) {
            if ($qty <= 0) {
                unset($cart[$id]);
            } else {
                $cart[$id]['qty'] = $qty;
                $cart[$id]['subtotal'] = $qty * $cart[$id]['price'];
            }
            $this->session->set('cart', $cart);
            return true;
        }
        return false;
    }

    // Menghapus item dari cart
    public function remove($id)
    {
        $cart = $this->session->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            $this->session->set('cart', $cart);
            return true;
        }
        return false;
    }

    // Menghitung total
    public function total()
    {
        $cart = $this->session->get('cart');
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }

    // Mengosongkan keranjang belanja
    public function destroy()
    {
        $this->session->set('cart', []);
        return true;
    }

    // Mendapatkan isi keranjang belanja
    public function contents()
    {
        return $this->session->get('cart');
    }
}

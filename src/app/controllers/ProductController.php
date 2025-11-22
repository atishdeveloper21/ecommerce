<?php

class ProductController extends Controller {

    public function detail() {
        $id = $_GET['id'] ?? 0;
        $product = new Product();
        $data = $product->getById($id);
        return $this->view('product-detail', ['product' => $data]);
    }
}

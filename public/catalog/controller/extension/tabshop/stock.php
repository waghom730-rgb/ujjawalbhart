<?php
class ControllerExtensionTabShopStock extends Controller
{
    public function index()
    {
        $this->load->language('api/cart');
        $this->load->model('catalog/product');
		$this->load->model('catalog/category');
        $this->load->model('tool/image');

        $json = array();
        $json['products'] = array();
        $filter_data = array();
        $results = $this->model_catalog_product->getProducts($filter_data);
        foreach ($results as $result) {
            if ($result['image']) {
                $image = $this->model_tool_image->resize($result['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_product_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_product_height'));
            } else {
                $image = $this->model_tool_image->resize('placeholder.png', $this->config->get('theme_' . $this->config->get('config_theme') . '_image_product_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_product_height'));
            }
            if ($this->customer->isLogged() || !$this->config->get('config_customer_price')) {
                $price = $this->tax->calculate($result['price'], $result['tax_class_id'], $this->config->get('config_tax'));
            } else {
                $price = false;
            }
            if ($this->config->get('config_tax')) {
                $tax = (float) $result['special'] ? $result['special'] : $result['price'];
            } else {
                $tax = false;
            }
            if ($this->config->get('config_review_status')) {
                $rating = (int) $result['rating'];
            } else {
                $rating = false;
            }
			if (count($this->model_catalog_product->getCategories($result['product_id'])) > 0) {
				$category = $this->model_catalog_category->getCategory($this->model_catalog_product->getCategories($result['product_id'])[0]['category_id'])['name'];
			}

            $data['products'][] = array(
                'id' => $result['product_id'],
				'title' => html_entity_decode($result['name'], ENT_QUOTES, 'UTF-8'),
				'description' => utf8_substr(trim(strip_tags(html_entity_decode($result['description'], ENT_QUOTES, 'UTF-8'))), 0, $this->config->get('theme_' . $this->config->get('config_theme') . '_product_description_length')) . '..',
                'price' => $price,
				'image' => $image,
                'costprice' => 0,
            	'taxid' => $result['tax_class_id'],
            	'stockqty' => $result['quantity'],
            	'discountid' => 0,
            	'category' => html_entity_decode($category, ENT_QUOTES, 'UTF-8'),
            	'attribute' => 0,    
                'tax' => $price - $result['price'],
                'minimum' => $result['minimum'] > 0 ? $result['minimum'] : 1,
                'rating' => $result['rating'],
                'href' => $this->url->link('product/product', 'product_id=' . $result['product_id']),
            );
        }
        $json['products'] = $data['products'];
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
}
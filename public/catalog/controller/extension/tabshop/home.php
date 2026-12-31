<?php
class ControllerExtensionTabShopHome extends Controller
{
    public function index()
    {
        $this->response->addHeader('Content-Type: text/plain');
        $this->response->setOutput("true");
    }
}
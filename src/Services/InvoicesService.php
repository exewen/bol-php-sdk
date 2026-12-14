<?php
declare(strict_types=1);

namespace Exewen\Bol\Services;

use Exewen\Config\Contract\ConfigInterface;
use Exewen\Http\Constants\HttpEnum;
use Exewen\Http\Contract\HttpClientInterface;

class InvoicesService
{
    private $httpClient;
    private $driver;
    private $invoiceRequestsUrl = '/retailer/shipments/invoices/requests';
    private $uploadInvoiceUrl = '/retailer/shipments/invoices/{shipment-id}';

    public function __construct(HttpClientInterface $httpClient, ConfigInterface $config)
    {
        $this->httpClient = $httpClient;
        $this->driver     = $config->get('bol.channel_api');
    }

    /**
     * 获取发票请求列表
     * @param array $params shipment-id / page / state(OPEN|UPLOAD_ERROR|ALL)
     * @param array $header
     * @return string
     */
    public function getInvoiceRequests(array $params, array $header = []): string
    {
        $header['Accept'] = 'application/vnd.retailer.v10+json';
        $response = $this->httpClient->get($this->driver, $this->invoiceRequestsUrl, $params, $header);
        return $response->getBody()->getContents();
    }

    /**
     * 上传指定 shipment 的发票(PDF)
     * @param string $shipmentId
     * @param string $filePath 本地发票文件路径
     * @param array $header
     * @return string
     */
    public function uploadInvoice(string $shipmentId, $data, array $header = []): string
    {
//        $header['Accept']       = 'application/vnd.retailer.v10+json';
//        $header['Content-Type'] = 'multipart/form-data';
        $url   = str_replace('{shipment-id}', $shipmentId, $this->uploadInvoiceUrl);
        $response = $this->httpClient->post($this->driver, $url, $data, $header, [], HttpEnum::TYPE_MULTIPART);
        return $response->getBody()->getContents();
    }


}

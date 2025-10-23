<?php
declare(strict_types=1);

/**
 * @category    M2Commerce Enterprise
 * @package     M2Commerce_BestSellerWidget
 * @copyright   Copyright (c) 2025 M2Commerce Enterprise
 * @author      dawoodgondaldev@gmail.com
 */

namespace M2Commerce\BestSellerWidget\Block\Widget;

use Magento\Catalog\Block\Product\AbstractProduct;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Helper\Image;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ProductFactory;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Pricing\Price\FinalPrice;
use Magento\Checkout\Helper\Cart as CartHelper;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Pricing\Render;
use Magento\Sales\Model\ResourceModel\Report\Bestsellers\CollectionFactory as BestsellerCollectionFactory;
use Magento\Store\Model\ScopeInterface;
use Magento\Widget\Block\BlockInterface;

class Bestsellerdproduct extends AbstractProduct implements BlockInterface
{
    /**
     * @var string
     */
    protected $_template = 'widget/bestsellerproduct.phtml';

    /**
     * @var BestsellerCollectionFactory
     */
    protected $bestsellerCollectionFactory;

    /**
     * @var ProductFactory
     */
    protected $productLoader;

    /**
     * @var Image
     */
    protected $imageHelper;

    /**
     * @var CartHelper
     */
    protected $cartHelper;

    /**
     * @var ResourceConnection
     */
    protected $resourceConnection;

    /**
     * @var CollectionFactory
     */
    protected $productCollectionFactory;

    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * @param Context $context
     * @param BestsellerCollectionFactory $bestsellerCollectionFactory
     * @param ProductFactory $productFactory
     * @param ResourceConnection $resourceConnection
     * @param CollectionFactory $productCollectionFactory
     * @param CartHelper $cartHelper
     * @param ScopeConfigInterface $scopeConfig
     * @param array $data
     */
    public function __construct(
        Context                     $context,
        BestsellerCollectionFactory $bestsellerCollectionFactory,
        ProductFactory              $productFactory,
        ResourceConnection          $resourceConnection,
        CollectionFactory           $productCollectionFactory,
        CartHelper                  $cartHelper,
        ScopeConfigInterface        $scopeConfig,
        array                       $data = []
    ) {
        $this->bestsellerCollectionFactory = $bestsellerCollectionFactory;
        $this->productLoader = $productFactory;
        $this->imageHelper = $context->getImageHelper();
        $this->resourceConnection = $resourceConnection;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->cartHelper = $cartHelper;
        $this->scopeConfig = $scopeConfig;

        parent::__construct($context, $data);
    }

    /**
     * @return Image
     */
    public function imageHelperObj()
    {
        return $this->imageHelper;
    }

    /**
     * @return array|Collection
     */
    public function getBestsellerProduct()
    {
        if (!$this->isEnabled()) {
            return [];
        }

        $limit = $this->getProductLimit();
        $connection = $this->resourceConnection->getConnection();
        $table = $connection->getTableName('sales_order_item');

        $select = $connection->select()
            ->from(['soi' => $table], ['product_id', 'qty_ordered' => 'SUM(qty_ordered)'])
            ->group('soi.product_id')
            ->order('qty_ordered DESC')
            ->limit($limit);

        $productIds = $connection->fetchCol($select);

        if (empty($productIds)) {
            return [];
        }

        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToSelect('*')
            ->addFieldToFilter('entity_id', ['in' => $productIds])
            ->setPageSize($limit);

        return $collection;
    }

    /**
     * Check module enabled in config
     */
    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            'bestsellerwidget/general/enable',
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * @return int
     */
    public function getProductLimit()
    {
        return (int)$this->getData('productcount');
    }

    /**
     * @return int
     */
    public function getProductImageWidth()
    {
        return (int)$this->getData('imagewidth');
    }

    /**
     * @return int
     */
    public function getProductImageHeight()
    {
        return (int)$this->getData('imageheight');
    }

    /**
     * @return CartHelper
     */
    public function getCartHelper()
    {
        return $this->cartHelper;
    }

    /**
     * @param $id
     * @return Product
     */
    public function getLoadProduct($id)
    {
        return $this->productLoader->create()->load($id);
    }

    /**
     * @param $product
     * @param $additional
     * @return string
     */
    public function getAddToCartUrl($product, $additional = [])
    {
        return $this->cartHelper->getAddUrl($product, $additional);
    }

    /**
     * @param Product $product
     * @param $priceType
     * @param $renderZone
     * @param array $arguments
     * @return string
     * @throws LocalizedException
     */
    public function getProductPriceHtml(Product $product, $priceType = null, $renderZone = Render::ZONE_ITEM_LIST, array $arguments = [])
    {
        $arguments['zone'] = $arguments['zone'] ?? $renderZone;
        $arguments['price_id'] = $arguments['price_id'] ?? 'old-price-' . $product->getId() . '-' . $priceType;
        $arguments['include_container'] = $arguments['include_container'] ?? true;
        $arguments['display_minimal_price'] = $arguments['display_minimal_price'] ?? true;

        $priceRender = $this->getLayout()->getBlock('product.price.render.default');

        return $priceRender ? $priceRender->render(FinalPrice::PRICE_CODE, $product, $arguments) : '';
    }
}

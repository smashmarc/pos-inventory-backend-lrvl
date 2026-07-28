<?php

namespace App\Support;

class Abilities
{
    public const CATEGORY_VIEW_ANY = 'category.viewAny';
    public const CATEGORY_VIEW = 'category.view';
    public const CATEGORY_CREATE = 'category.create';
    public const CATEGORY_UPDATE = 'category.update';
    public const CATEGORY_DELETE = 'category.delete';

    public const PRODUCT_VIEW_ANY = 'product.viewAny';
    public const PRODUCT_VIEW = 'product.view';
    public const PRODUCT_CREATE = 'product.create';
    public const PRODUCT_UPDATE = 'product.update';
    public const PRODUCT_DELETE = 'product.delete';

    public const SUPPLIER_VIEW_ANY = 'supplier.viewAny';
    public const SUPPLIER_VIEW = 'supplier.view';
    public const SUPPLIER_CREATE = 'supplier.create';
    public const SUPPLIER_UPDATE = 'supplier.update';
    public const SUPPLIER_DELETE = 'supplier.delete';

    public const STOCK_VIEW_ANY = 'stock.viewAny';
    public const STOCK_ADJUST = 'stock.adjust';

    public const STOCK_MOVEMENT_VIEW_ANY = 'stock_movement.viewAny';
    public const STOCK_MOVEMENT_VIEW = 'stock_movement.view';

    public const PURCHASE_ORDER_VIEW_ANY = 'purchase_order.viewAny';
    public const PURCHASE_ORDER_VIEW = 'purchase_order.view';
    public const PURCHASE_ORDER_CREATE = 'purchase_order.create';
    public const PURCHASE_ORDER_UPDATE = 'purchase_order.update';
    public const PURCHASE_ORDER_DELETE = 'purchase_order.delete';
    public const PURCHASE_ORDER_SUBMIT = 'purchase_order.submit';
    public const PURCHASE_ORDER_APPROVE = 'purchase_order.approve';
    public const PURCHASE_ORDER_SEND = 'purchase_order.send';
    public const PURCHASE_ORDER_CANCEL = 'purchase_order.cancel';
    public const PURCHASE_ORDER_CONFIRM_SUPPLIER = 'purchase_order.confirm_supplier';
    public const PURCHASE_ORDER_RECEIVE = 'purchase_order.receive';
    public const PURCHASE_ORDER_CLOSE = 'purchase_order.close';

    public const TRANSACTION_VIEW_ANY = 'transaction.viewAny';
    public const TRANSACTION_VIEW = 'transaction.view';
    public const TRANSACTION_CREATE = 'transaction.create';
    public const TRANSACTION_VOID = 'transaction.void';

    public const CUSTOMER_VIEW_ANY = 'customer.viewAny';
    public const CUSTOMER_VIEW = 'customer.view';
    public const CUSTOMER_CREATE = 'customer.create';
    public const CUSTOMER_UPDATE = 'customer.update';
    public const CUSTOMER_DELETE = 'customer.delete';

    public const REPORT_VIEW = 'report.view';
    public const REPORT_EXPORT = 'report.export';

    public const USER_VIEW_ANY = 'user.viewAny';
    public const USER_VIEW = 'user.view';
    public const USER_CREATE = 'user.create';
    public const USER_UPDATE = 'user.update';
    public const USER_DELETE = 'user.delete';
    public const USER_DEACTIVATE = 'user.deactivate';

    public const ROLE_VIEW_ANY = 'role.viewAny';
    public const ROLE_VIEW = 'role.view';
    public const ROLE_CREATE = 'role.create';
    public const ROLE_UPDATE = 'role.update';
    public const ROLE_DELETE = 'role.delete';
    public const ROLE_SYNC_PERMISSIONS = 'role.syncPermissions';

    public const PERMISSION_VIEW_ANY = 'permission.viewAny';
    public const PERMISSION_VIEW = 'permission.view';
    public const PERMISSION_CREATE = 'permission.create';
    public const PERMISSION_UPDATE = 'permission.update';
    public const PERMISSION_DELETE = 'permission.delete';

    public const PRODUCT_LOT_VIEW_ANY = 'product_lot.viewAny';
    public const PRODUCT_LOT_VIEW = 'product_lot.view';
    public const PRODUCT_LOT_CREATE = 'product_lot.create';
    public const PRODUCT_LOT_UPDATE = 'product_lot.update';
    public const PRODUCT_LOT_DELETE = 'product_lot.delete';

    public const LOG_VIEW  = 'log.view';
    public const LOG_CLEAR = 'log.clear';

    public static function all(): array
    {
        return [
            self::CATEGORY_VIEW_ANY,
            self::CATEGORY_VIEW,
            self::CATEGORY_CREATE,
            self::CATEGORY_UPDATE,
            self::CATEGORY_DELETE,
            self::PRODUCT_VIEW_ANY,
            self::PRODUCT_VIEW,
            self::PRODUCT_CREATE,
            self::PRODUCT_UPDATE,
            self::PRODUCT_DELETE,
            self::SUPPLIER_VIEW_ANY,
            self::SUPPLIER_VIEW,
            self::SUPPLIER_CREATE,
            self::SUPPLIER_UPDATE,
            self::SUPPLIER_DELETE,
            self::STOCK_VIEW_ANY,
            self::STOCK_ADJUST,
            self::STOCK_MOVEMENT_VIEW_ANY,
            self::STOCK_MOVEMENT_VIEW,
            self::PURCHASE_ORDER_VIEW_ANY,
            self::PURCHASE_ORDER_VIEW,
            self::PURCHASE_ORDER_CREATE,
            self::PURCHASE_ORDER_UPDATE,
            self::PURCHASE_ORDER_DELETE,
            self::PURCHASE_ORDER_SUBMIT,
            self::PURCHASE_ORDER_APPROVE,
            self::PURCHASE_ORDER_SEND,
            self::PURCHASE_ORDER_CANCEL,
            self::PURCHASE_ORDER_CONFIRM_SUPPLIER,
            self::PURCHASE_ORDER_RECEIVE,
            self::PURCHASE_ORDER_CLOSE,
            self::TRANSACTION_VIEW_ANY,
            self::TRANSACTION_VIEW,
            self::TRANSACTION_CREATE,
            self::TRANSACTION_VOID,
            self::CUSTOMER_VIEW_ANY,
            self::CUSTOMER_VIEW,
            self::CUSTOMER_CREATE,
            self::CUSTOMER_UPDATE,
            self::CUSTOMER_DELETE,
            self::REPORT_VIEW,
            self::REPORT_EXPORT,
            self::USER_VIEW_ANY,
            self::USER_VIEW,
            self::USER_CREATE,
            self::USER_UPDATE,
            self::USER_DELETE,
            self::USER_DEACTIVATE,
            self::ROLE_VIEW_ANY,
            self::ROLE_VIEW,
            self::ROLE_CREATE,
            self::ROLE_UPDATE,
            self::ROLE_DELETE,
            self::ROLE_SYNC_PERMISSIONS,
            self::PERMISSION_VIEW_ANY,
            self::PERMISSION_VIEW,
            self::PERMISSION_CREATE,
            self::PERMISSION_UPDATE,
            self::PERMISSION_DELETE,
            self::PRODUCT_LOT_VIEW_ANY,
            self::PRODUCT_LOT_VIEW,
            self::PRODUCT_LOT_CREATE,
            self::PRODUCT_LOT_UPDATE,
            self::PRODUCT_LOT_DELETE,
            self::LOG_VIEW,
            self::LOG_CLEAR,
        ];
    }
}

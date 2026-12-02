
<style>
    .product-page {
        max-width: 1150px;
        margin: 0 auto;
    }

    .product-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .product-header h1 {
        font-size: 25px;
        font-weight: 700;
        margin: 0;
        color: #1e293b;
    }

    .product-header p {
        color: #64748b;
        margin: 6px 0 0;
        font-size: 14px;
    }

    .product-card {
        border: 1px solid #e8edf3;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .045);
        overflow: hidden;
    }

    .product-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf0f4;
        background: #fff;
    }

    .product-card-header h5 {
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        font-size: 17px;
    }

    .product-card-body {
        padding: 25px;
    }

    .product-label {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 9px;
        display: block;
    }

    .product-input {
        min-height: 46px;
        border: 1px solid #dce3eb;
        border-radius: 9px;
        padding: 10px 14px;
        font-size: 14px;
        transition: .2s;
        box-shadow: none !important;
    }

    .product-input:focus {
        border-color: #3b82f6;
    }

    .product-input.is-invalid {
        border-color: #dc3545;
    }

    .product-hint {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 7px;
        display: block;
    }

    .product-error {
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }

    .product-btn {
        border-radius: 9px;
        padding: 11px 22px;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .product-btn:hover {
        transform: translateY(-1px);
    }

    .product-image-preview {
        width: 100%;
        max-width: 180px;
        aspect-ratio: 1;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .product-info-box {
        padding: 20px;
        border: 1px solid #edf0f4;
        border-radius: 12px;
        background: #fff;
        height: 100%;
    }

    .product-info-label {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 9px;
    }

    .product-info-value {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        overflow-wrap: anywhere;
    }

    .product-show-image {
        width: 100%;
        max-width: 360px;
        aspect-ratio: 1;
        object-fit: cover;
        border-radius: 15px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .product-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media (max-width: 767px) {
        .product-page {
            padding: 0 5px;
        }

        .product-header h1 {
            font-size: 21px;
        }

        .product-card-body {
            padding: 17px;
        }

        .product-card-header {
            padding: 17px;
        }

        .product-info-box {
            padding: 16px;
        }

        .product-actions {
            width: 100%;
        }

        .product-actions .btn {
            flex: 1;
        }
    }
</style>

<?php
session_start();
include 'header.php';
require_once __DIR__ . '/config/database.php';

// Lấy id sản phẩm từ GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo '<div class="container py-5"><div class="alert alert-danger">Không tìm thấy sản phẩm!</div></div>';
    include 'footer.php';
    exit;
}

// Truy vấn sản phẩm
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    echo '<div class="container py-5"><div class="alert alert-danger">Không tìm thấy sản phẩm!</div></div>';
    include 'footer.php';
    exit;
}

// Lấy các ảnh phụ
$img_stmt = $pdo->prepare('SELECT image_url FROM product_images WHERE product_id = ?');
$img_stmt->execute([$id]);
$images = $img_stmt->fetchAll();
?>
<!--start product details-->
<section class="py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-xl-7">
                <div class="product-images">
                    <div class="product-zoom-images">
                        <div class="row row-cols-2 g-3">
                            <div class="col">
                                <div class="img-thumb-container overflow-hidden position-relative"
                                    data-fancybox="gallery"
                                    data-src="assets/images/product-images/<?= htmlspecialchars($product['thumbnail']) ?>">
                                    <img src="assets/images/product-images/<?= htmlspecialchars($product['thumbnail']) ?>"
                                        class="img-fluid" alt="">
                                </div>
                            </div>
                            <?php foreach ($images as $img): ?>
                            <div class="col">
                                <div class="img-thumb-container overflow-hidden position-relative"
                                    data-fancybox="gallery"
                                    data-src="assets/images/product-images/<?= htmlspecialchars($img['image_url']) ?>">
                                    <img src="assets/images/product-images/<?= htmlspecialchars($img['image_url']) ?>"
                                        class="img-fluid" alt="">
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <!--end row-->
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-5">
                <div class="product-info">
                    <h4 class="product-title fw-bold mb-1"><?= htmlspecialchars($product['name']) ?></h4>
                    <div class="product-rating">
                        <div class="hstack gap-2 border p-1 mt-3 width-content">
                            <div><span class="rating-number">4.8</span><i class="bi bi-star-fill ms-1 text-warning"></i>
                            </div>
                            <div class="vr"></div>
                            <div>162 Ratings</div>
                        </div>
                    </div>
                    <hr>
                    <div class="product-price d-flex align-items-center gap-3">
                        <div class="h4 fw-bold"><?= number_format($product['price'], 0, ',', '.') ?>₫</div>
                        <div class="h5 fw-light text-muted">Kho: <?= $product['stock'] ?></div>
                    </div>
                    <p class="fw-bold mb-0 mt-1 text-success">inclusive of all taxes</p>
                    <div class="cart-buttons mt-3">
                        <form method="post" class="buttons d-flex flex-column flex-lg-row gap-3 mt-4">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart"
                                class="btn btn-lg btn-dark btn-ecomm px-5 py-3 col-lg-6"><i
                                    class="bi bi-basket2 me-2"></i>Thêm vào giỏ hàng</button>
                            <a href="javascript:;" class="btn btn-lg btn-outline-dark btn-ecomm px-5 py-3"><i
                                    class="bi bi-suit-heart me-2"></i>Wishlist</a>
                        </form>
                    </div>
                    <hr class="my-3">
                    <div class="product-info">
                        <h6 class="fw-bold mb-3">Product Details</h6>
                        <p class="mb-1"><?= nl2br(htmlspecialchars($product['descriptions'])) ?></p>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->
    </div>
</section>
<!--start product details-->


<!--start product details-->
<section class="section-padding">
    <div class="container">
        <div class="separator pb-3">
            <div class="line"></div>
            <h3 class="mb-0 h3 fw-bold">Similar Products</h3>
            <div class="line"></div>
        </div>
        <div class="similar-products">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-5 g-4">
                <div class="col">
                    <a href="javascript:;">
                        <div class="card rounded-0">
                            <img src="assets/images/best-sellar/03.webp" alt="" class="card-img-top rounded-0">
                            <div class="card-body border-top">
                                <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                                <p class="mb-0 product-short-name">Color Printed Kurta</p>
                                <div class="product-price d-flex align-items-center gap-3 mt-2">
                                    <div class="h6 fw-bold">$458</div>
                                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                    <div class="h6 fw-bold text-danger">(70% off)</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="javascript:;">
                        <div class="card rounded-0">
                            <img src="assets/images/new-arrival/02.webp" alt="" class="card-img-top rounded-0">
                            <div class="card-body border-top">
                                <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                                <p class="mb-0 product-short-name">Color Printed Kurta</p>
                                <div class="product-price d-flex align-items-center gap-3 mt-2">
                                    <div class="h6 fw-bold">$458</div>
                                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                    <div class="h6 fw-bold text-danger">(70% off)</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="javascript:;">
                        <div class="card rounded-0">
                            <img src="assets/images/best-sellar/02.webp" alt="" class="card-img-top rounded-0">
                            <div class="card-body border-top">
                                <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                                <p class="mb-0 product-short-name">Color Printed Kurta</p>
                                <div class="product-price d-flex align-items-center gap-3 mt-2">
                                    <div class="h6 fw-bold">$458</div>
                                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                    <div class="h6 fw-bold text-danger">(70% off)</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="javascript:;">
                        <div class="card rounded-0">
                            <img src="assets/images/new-arrival/04.webp" alt="" class="card-img-top rounded-0">
                            <div class="card-body border-top">
                                <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                                <p class="mb-0 product-short-name">Color Printed Kurta</p>
                                <div class="product-price d-flex align-items-center gap-3 mt-2">
                                    <div class="h6 fw-bold">$458</div>
                                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                    <div class="h6 fw-bold text-danger">(70% off)</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="javascript:;">
                        <div class="card rounded-0">
                            <img src="assets/images/new-arrival/05.webp" alt="" class="card-img-top rounded-0">
                            <div class="card-body border-top">
                                <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                                <p class="mb-0 product-short-name">Color Printed Kurta</p>
                                <div class="product-price d-flex align-items-center gap-3 mt-2">
                                    <div class="h6 fw-bold">$458</div>
                                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                    <div class="h6 fw-bold text-danger">(70% off)</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="javascript:;">
                        <div class="card rounded-0">
                            <img src="assets/images/trending-product/03.webp" alt="" class="card-img-top rounded-0">
                            <div class="card-body border-top">
                                <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                                <p class="mb-0 product-short-name">Color Printed Kurta</p>
                                <div class="product-price d-flex align-items-center gap-3 mt-2">
                                    <div class="h6 fw-bold">$458</div>
                                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                    <div class="h6 fw-bold text-danger">(70% off)</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="javascript:;">
                        <div class="card rounded-0">
                            <img src="assets/images/featured-products/05.webp" alt="" class="card-img-top rounded-0">
                            <div class="card-body border-top">
                                <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                                <p class="mb-0 product-short-name">Color Printed Kurta</p>
                                <div class="product-price d-flex align-items-center gap-3 mt-2">
                                    <div class="h6 fw-bold">$458</div>
                                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                    <div class="h6 fw-bold text-danger">(70% off)</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="javascript:;">
                        <div class="card rounded-0">
                            <img src="assets/images/trending-product/05.webp" alt="" class="card-img-top rounded-0">
                            <div class="card-body border-top">
                                <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                                <p class="mb-0 product-short-name">Color Printed Kurta</p>
                                <div class="product-price d-flex align-items-center gap-3 mt-2">
                                    <div class="h6 fw-bold">$458</div>
                                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                    <div class="h6 fw-bold text-danger">(70% off)</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="javascript:;">
                        <div class="card rounded-0">
                            <img src="assets/images/trending-product/01.webp" alt="" class="card-img-top rounded-0">
                            <div class="card-body border-top">
                                <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                                <p class="mb-0 product-short-name">Color Printed Kurta</p>
                                <div class="product-price d-flex align-items-center gap-3 mt-2">
                                    <div class="h6 fw-bold">$458</div>
                                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                    <div class="h6 fw-bold text-danger">(70% off)</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="javascript:;">
                        <div class="card rounded-0">
                            <img src="assets/images/trending-product/02.webp" alt="" class="card-img-top rounded-0">
                            <div class="card-body border-top">
                                <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                                <p class="mb-0 product-short-name">Color Printed Kurta</p>
                                <div class="product-price d-flex align-items-center gap-3 mt-2">
                                    <div class="h6 fw-bold">$458</div>
                                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                    <div class="h6 fw-bold text-danger">(70% off)</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>


            </div>
            <!--end row-->
        </div>
    </div>
</section>
<!--end product details-->


</div>
<!--end page content-->


<?php include 'footer.php'; ?>
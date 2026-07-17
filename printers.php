<?php
$pageTitle = 'All Printers';
require_once 'includes/header.php';

// Filters
$brandFilter = isset($_GET['brand']) ? sanitize($conn, $_GET['brand']) : '';
$typeFilter = isset($_GET['type']) ? sanitize($conn, $_GET['type']) : '';
$conditionFilter = isset($_GET['condition']) ? sanitize($conn, $_GET['condition']) : '';
$searchQuery = isset($_GET['q']) ? sanitize($conn, $_GET['q']) : '';
$sortBy = isset($_GET['sort']) ? sanitize($conn, $_GET['sort']) : 'newest';

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

// Build query
$where = "WHERE status = 'active'";
$params = array();

if ($brandFilter) {
    $where .= " AND brand = '$brandFilter'";
}
if ($typeFilter) {
    $where .= " AND printer_type = '$typeFilter'";
}
if ($conditionFilter) {
    $where .= " AND condition_status = '$conditionFilter'";
}
if ($searchQuery) {
    // Split search query into words for multi-word fuzzy matching
    $searchWords = preg_split('/[\s\-_,.]+/', $searchQuery);
    $searchWords = array_filter($searchWords, function($w) { return strlen(trim($w)) >= 1; });
    
    if (!empty($searchWords)) {
        $wordConditions = array();
        foreach ($searchWords as $word) {
            $word = sanitize($conn, trim($word));
            if (strlen($word) < 1) continue;
            $wordConditions[] = "(name LIKE '%$word%' OR brand LIKE '%$word%' OR model_number LIKE '%$word%' OR printer_type LIKE '%$word%' OR condition_status LIKE '%$word%' OR SOUNDEX(name) = SOUNDEX('$word') OR SOUNDEX(brand) = SOUNDEX('$word') OR SOUNDEX(model_number) = SOUNDEX('$word'))";
        }
        if (!empty($wordConditions)) {
            $where .= " AND (" . implode(" OR ", $wordConditions) . ")";
        }
    }
}

// Sort
$orderBy = "ORDER BY created_at DESC";
switch ($sortBy) {
    case 'price_low': $orderBy = "ORDER BY discounted_price ASC"; break;
    case 'price_high': $orderBy = "ORDER BY discounted_price DESC"; break;
    case 'name_az': $orderBy = "ORDER BY name ASC"; break;
    case 'oldest': $orderBy = "ORDER BY created_at ASC"; break;
    default: $orderBy = "ORDER BY created_at DESC"; break;
}

// Count total
$countRow = $conn->query("SELECT COUNT(*) as total FROM printers $where")->fetch_assoc();
$total = $countRow['total'];
$totalPages = ceil($total / $perPage);

// Fetch printers
$printers = $conn->query("SELECT * FROM printers $where $orderBy LIMIT $perPage OFFSET $offset");

// Get all brands for filter
$allBrands = $conn->query("SELECT name FROM printer_brands ORDER BY name ASC");
?>

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Printers</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active text-primary">Printers</li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <div class="container-fluid py-5">
        <div class="container py-5">

            <!-- Live Search Bar -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="position-relative" id="printersSearchWrapper">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class="fa fa-search text-muted"></i></span>
                            <input type="text" class="form-control border-start-0 rounded-end-pill" id="printersLiveSearch" placeholder="Search printers... type anything e.g. hp laser jet, canon inkjet..." autocomplete="off" value="<?php echo htmlspecialchars(isset($_GET['q']) ? $_GET['q'] : ''); ?>">
                        </div>
                        <div id="printersSearchResults" class="position-absolute bg-white shadow-lg rounded w-100 mt-1" style="z-index:9999;display:none;max-height:400px;overflow-y:auto;"></div>
                    </div>
                </div>
            </div>

            <!-- Filters Row -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="row g-2 align-items-end bg-light p-3 rounded filters-bar">
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold small mb-1">Brand</label>
                            <select id="filterBrand" class="form-select form-select-sm">
                                <option value="">All Brands</option>
                                <?php if($allBrands): while($b = $allBrands->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($b['name']); ?>" <?php echo $brandFilter == $b['name'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($b['name']); ?></option>
                                <?php endwhile; endif; ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold small mb-1">Type</label>
                            <select id="filterType" class="form-select form-select-sm">
                                <option value="">All Types</option>
                                <option value="Laser" <?php echo $typeFilter == 'Laser' ? 'selected' : ''; ?>>Laser</option>
                                <option value="InkJet" <?php echo $typeFilter == 'InkJet' ? 'selected' : ''; ?>>InkJet</option>
                                <option value="InkTank" <?php echo $typeFilter == 'InkTank' ? 'selected' : ''; ?>>Ink Tank</option>
                                <option value="Dot Matrix" <?php echo $typeFilter == 'Dot Matrix' ? 'selected' : ''; ?>>Dot Matrix</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold small mb-1">Condition</label>
                            <select id="filterCondition" class="form-select form-select-sm">
                                <option value="">All</option>
                                <option value="New" <?php echo $conditionFilter == 'New' ? 'selected' : ''; ?>>New</option>
                                <option value="Used" <?php echo $conditionFilter == 'Used' ? 'selected' : ''; ?>>Used</option>
                                <option value="Refurbished" <?php echo $conditionFilter == 'Refurbished' ? 'selected' : ''; ?>>Refurbished</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold small mb-1">Sort By</label>
                            <select id="filterSort" class="form-select form-select-sm">
                                <option value="newest" <?php echo $sortBy == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="price_low" <?php echo $sortBy == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sortBy == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="name_az" <?php echo $sortBy == 'name_az' ? 'selected' : ''; ?>>Name: A-Z</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Info -->
            <div class="d-flex justify-content-between align-items-center mb-4" id="resultsInfo">
                <p class="mb-0 text-muted">Showing <?php echo $total; ?> printer<?php echo $total != 1 ? 's' : ''; ?></p>
                <?php if ($searchQuery || $brandFilter || $typeFilter || $conditionFilter): ?>
                <a href="printers.php" class="btn btn-outline-secondary btn-sm">Clear Filters <i class="fa fa-times ms-1"></i></a>
                <?php endif; ?>
            </div>

            <!-- Printers Grid -->
            <div class="row g-4" id="printersGrid">
                <?php if ($printers->num_rows == 0): ?>
                <div class="col-12 text-center py-5">
                    <i class="fa fa-search fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No printers found</h4>
                    <p class="text-muted">Try adjusting your search or filters</p>
                    <a href="printers.php" class="btn btn-primary rounded-pill">View All Printers</a>
                </div>
                <?php else: ?>
                <?php while($printer = $printers->fetch_assoc()): ?>
                <div class="col-6 col-md-6 col-lg-4 col-xl-3 wow fadeInUp printer-card-col">
                    <div class="categories-item-inner h-100 shadow-sm rounded">
                        <div class="categories-img rounded-top position-relative">
                            <img src="<?php echo $printer['image_path'] ?: 'img/no-image.png'; ?>" class="img-fluid w-100 rounded-top printer-card-img" alt="<?php echo $printer['name']; ?>" onerror="this.onerror=null; this.src='img/no-image.png';">
                            <div class="position-absolute top-0 start-0 m-1 m-md-2">
                                <?php echo getConditionBadge($printer['condition_status']); ?>
                            </div>
                            <div class="position-absolute top-0 end-0 m-1 m-md-2">
                                <span class="badge bg-dark printer-badge"><?php echo $printer['brand']; ?></span>
                            </div>
                        </div>
                        <div class="categories-content rounded-bottom p-2 p-md-3">
                            <h5 class="mb-2 printer-card-title"><?php echo $printer['name']; ?></h5>
                            <div class="mb-2">
                                <?php if($printer['market_price'] > $printer['discounted_price']): ?>
                                <small class="text-decoration-line-through text-muted me-2"><?php echo formatPrice($printer['market_price']); ?></small>
                                <?php endif; ?>
                                <span class="fw-bold text-primary"><?php echo formatPrice($printer['discounted_price']); ?></span>
                            </div>
                            <div class="small text-muted mb-3 printer-card-specs">
                                <span class="me-2"><i class="fa fa-print"></i> <?php echo $printer['printer_type']; ?></span>
                                <span class="me-2"><i class="fa fa-palette"></i> <?php echo $printer['color_type']; ?></span>
                                <span><i class="fa fa-wifi"></i> <?php $connParts = explode(',', $printer['connectivity']); echo $connParts[0]; ?></span>
                            </div>
                            <div class="d-flex gap-2 printer-card-btns">
                                <a href="printer-detail.php?id=<?php echo $printer['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill flex-fill">View Detail</a>
                                <a href="order.php?id=<?php echo $printer['id']; ?>" class="btn btn-primary btn-sm rounded-pill flex-fill">Order Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav class="mt-5" id="paginationNav">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, array('page' => $page - 1))); ?>">Previous</a>
                    </li>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, array('page' => $i))); ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, array('page' => $page + 1))); ?>">Next</a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>

        </div>
    </div>

    <!-- Live Search & Filter Script for Printers Page -->
    <script>
    document.addEventListener('DOMContentLoaded', function(){
        var searchInput = document.getElementById('printersLiveSearch');
        var searchResults = document.getElementById('printersSearchResults');
        var printersGrid = document.getElementById('printersGrid');
        var resultsInfo = document.getElementById('resultsInfo');
        var paginationNav = document.getElementById('paginationNav');
        var filterBrand = document.getElementById('filterBrand');
        var filterType = document.getElementById('filterType');
        var filterCondition = document.getElementById('filterCondition');
        var filterSort = document.getElementById('filterSort');
        var searchTimer;

        function doLiveSearch() {
            var q = searchInput.value.trim();
            clearTimeout(searchTimer);
            if(q.length < 1) {
                searchResults.style.display = 'none';
                // Reload with filters only
                applyFilters();
                return;
            }

            searchTimer = setTimeout(function(){
                fetch('api/search.php?q=' + encodeURIComponent(q))
                .then(function(r){ return r.json(); })
                .then(function(data){
                    // Show dropdown suggestions
                    var html = '';
                    if(data.length === 0){
                        html = '<div class="p-3 text-muted text-center"><i class="fa fa-search me-2"></i>No printers found</div>';
                    } else {
                        data.forEach(function(p){
                            html += '<a href="printer-detail.php?id='+p.id+'" class="d-flex align-items-center p-2 border-bottom text-decoration-none text-dark search-result-item" style="gap:10px;">';
                            html += '<img src="'+(p.image_path || 'img/no-image.png')+'" style="width:45px;height:45px;object-fit:contain;border-radius:6px;background:#f8f9fa;" onerror="this.onerror=null; this.src=\'img/no-image.png\'">';
                            html += '<div><div class="fw-bold small">'+p.name+'</div>';
                            html += '<small class="text-muted">'+p.brand+' | '+p.condition_status+' | Rs. '+Number(p.discounted_price).toLocaleString()+'</small></div>';
                            html += '</a>';
                        });
                    }
                    searchResults.innerHTML = html;
                    searchResults.style.display = 'block';

                    // Also update the grid with live results
                    updateGridWithResults(data);
                });
            }, 300);
        }

        function updateGridWithResults(data) {
            var brand = filterBrand.value;
            var type = filterType.value;
            var condition = filterCondition.value;
            var sort = filterSort.value;

            // Client-side filter
            var filtered = data.filter(function(p){
                if(brand && p.brand !== brand) return false;
                if(type && p.printer_type !== type) return false;
                if(condition && p.condition_status !== condition) return false;
                return true;
            });

            // Client-side sort
            if(sort === 'price_low') filtered.sort(function(a,b){ return a.discounted_price - b.discounted_price; });
            if(sort === 'price_high') filtered.sort(function(a,b){ return b.discounted_price - a.discounted_price; });
            if(sort === 'name_az') filtered.sort(function(a,b){ return a.name.localeCompare(b.name); });

            resultsInfo.innerHTML = '<p class="mb-0 text-muted">Found ' + filtered.length + ' printer' + (filtered.length !== 1 ? 's' : '') + '</p><a href="printers.php" class="btn btn-outline-secondary btn-sm">Clear <i class="fa fa-times ms-1"></i></a>';

            if(paginationNav) paginationNav.style.display = 'none';

            if(filtered.length === 0){
                printersGrid.innerHTML = '<div class="col-12 text-center py-5"><i class="fa fa-search fa-3x text-muted mb-3 d-block"></i><h4 class="text-muted">No printers found</h4><p class="text-muted">Try different keywords or adjust filters</p></div>';
                return;
            }

            var gridHtml = '';
            filtered.forEach(function(p){
                var img = p.image_path || 'img/no-image.png';
                var marketPrice = p.market_price || 0;
                var discountedPrice = p.discounted_price || 0;
                gridHtml += '<div class="col-6 col-md-6 col-lg-4 col-xl-3 printer-card-col">';
                gridHtml += '<div class="categories-item-inner h-100 shadow-sm rounded">';
                gridHtml += '<div class="categories-img rounded-top position-relative">';
                gridHtml += '<img src="'+img+'" class="img-fluid w-100 rounded-top printer-card-img" alt="'+p.name+'" onerror="this.onerror=null; this.src=\'img/no-image.png\'">';
                gridHtml += '<div class="position-absolute top-0 end-0 m-1 m-md-2"><span class="badge bg-dark printer-badge">'+p.brand+'</span></div>';
                gridHtml += '<div class="position-absolute top-0 start-0 m-1 m-md-2"><span class="badge bg-'+(p.condition_status==='New'?'success':(p.condition_status==='Refurbished'?'warning':'info'))+'">'+p.condition_status+'</span></div>';
                gridHtml += '</div>';
                gridHtml += '<div class="categories-content rounded-bottom p-2 p-md-3">';
                gridHtml += '<h5 class="mb-2 printer-card-title">'+p.name+'</h5>';
                gridHtml += '<div class="mb-2">';
                if(marketPrice > discountedPrice) gridHtml += '<small class="text-decoration-line-through text-muted me-2">Rs. '+Number(marketPrice).toLocaleString()+'</small>';
                gridHtml += '<span class="fw-bold text-primary">Rs. '+Number(discountedPrice).toLocaleString()+'</span>';
                gridHtml += '</div>';
                gridHtml += '<div class="small text-muted mb-3 printer-card-specs"><span class="me-2"><i class="fa fa-print"></i> '+(p.printer_type||'')+'</span></div>';
                gridHtml += '<div class="d-flex gap-2 printer-card-btns">';
                gridHtml += '<a href="printer-detail.php?id='+p.id+'" class="btn btn-outline-primary btn-sm rounded-pill flex-fill">View Detail</a>';
                gridHtml += '<a href="order.php?id='+p.id+'" class="btn btn-primary btn-sm rounded-pill flex-fill">Order Now</a>';
                gridHtml += '</div></div></div></div>';
            });
            printersGrid.innerHTML = gridHtml;
        }

        function applyFilters(){
            var params = {};
            if(filterBrand.value) params.brand = filterBrand.value;
            if(filterType.value) params.type = filterType.value;
            if(filterCondition.value) params.condition = filterCondition.value;
            if(filterSort.value && filterSort.value !== 'newest') params.sort = filterSort.value;
            var q = searchInput.value.trim();
            if(q) params.q = q;

            var queryStr = Object.keys(params).map(function(k){ return k+'='+encodeURIComponent(params[k]); }).join('&');
            window.location.href = 'printers.php' + (queryStr ? '?' + queryStr : '');
        }

        // Live search on typing
        searchInput.addEventListener('input', doLiveSearch);

        // Filter change: if search is active, re-filter client-side; else reload
        [filterBrand, filterType, filterCondition, filterSort].forEach(function(el){
            el.addEventListener('change', function(){
                var q = searchInput.value.trim();
                if(q.length >= 1){
                    doLiveSearch();
                } else {
                    applyFilters();
                }
            });
        });

        // Close dropdown on outside click
        document.addEventListener('click', function(e){
            if(!e.target.closest('#printersSearchWrapper')) searchResults.style.display = 'none';
        });
    });
    </script>

<?php require_once 'includes/footer.php'; ?>

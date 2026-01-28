<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/deals.php';

$dealManager = new DealManager();
$auth = new Auth();

// Update expired deals
$dealManager->updateExpiredDeals();

// Get all categories
$categories = $dealManager->getCategories();

// Filter parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_id = isset($_GET['category']) ? intval($_GET['category']) : null;
$discount_type = isset($_GET['discount_type']) ? $_GET['discount_type'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 12; // Deals per page
$offset = ($page - 1) * $limit;

// Build filter conditions
$where_conditions = ["d.status = 'active'", "d.expiry_date >= CURDATE()", "b.is_approved = 1"];
$params = [];
$types = '';

// Search filter
if (!empty($search)) {
    $where_conditions[] = "(d.title LIKE ? OR d.description LIKE ? OR b.business_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'sss';
}

// Category filter
if ($category_id && $category_id > 0) {
    $where_conditions[] = "d.category_id = ?";
    $params[] = $category_id;
    $types .= 'i';
}

// Discount type filter
if (!empty($discount_type) && in_array($discount_type, ['percentage', 'fixed', 'special'])) {
    $where_conditions[] = "d.discount_type = ?";
    $params[] = $discount_type;
    $types .= 's';
}

// Sort order
$order_by = '';
switch ($sort) {
    case 'expiring':
        $order_by = 'd.expiry_date ASC';
        break;
    case 'popular':
        $order_by = 'd.clicks DESC';
        break;
    case 'discount':
        $order_by = 'CAST(d.discount_value AS DECIMAL) DESC';
        break;
    case 'oldest':
        $order_by = 'd.created_at ASC';
        break;
    default: // 'newest'
        $order_by = 'd.created_at DESC';
        break;
}

// Build main query
$query = "
    SELECT SQL_CALC_FOUND_ROWS
        d.*,
        b.business_name,
        b.logo,
        c.name as category_name,
        DATEDIFF(d.expiry_date, CURDATE()) as days_left
    FROM deals d
    JOIN businesses b ON d.business_id = b.id
    LEFT JOIN categories c ON d.category_id = c.id
    WHERE " . implode(' AND ', $where_conditions) . "
    ORDER BY $order_by
    LIMIT ? OFFSET ?
";

$params[] = $limit;
$params[] = $offset;
$types .= 'ii';

// Execute query
$conn = getConnection();
$stmt = $conn->prepare($query);

if ($types) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$deals = $result->fetch_all(MYSQLI_ASSOC);

// Get total count
$total_result = $conn->query("SELECT FOUND_ROWS() as total");
$total_row = $total_result->fetch_assoc();
$total_deals = $total_row['total'];
$total_pages = ceil($total_deals / $limit);

// Get popular deals for sidebar
$popular_deals = $dealManager->getActiveDeals(5, null, null);

// Get expiring soon deals (within 3 days)
$expiring_soon_query = "
    SELECT d.*, b.business_name 
    FROM deals d 
    JOIN businesses b ON d.business_id = b.id 
    WHERE d.status = 'active' 
    AND d.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY)
    AND b.is_approved = 1
    ORDER BY d.expiry_date ASC 
    LIMIT 5
";
$expiring_soon_result = $conn->query($expiring_soon_query);
$expiring_deals = $expiring_soon_result->fetch_all(MYSQLI_ASSOC);

// Set page title
$page_title = "All Deals";
$show_page_header = true;
$page_subtitle = "Discover amazing discounts and promotions in Abuja";

// Add specific CSS for deals page
$page_styles = '
    <style>
        .deals-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        
        .filter-sidebar {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .filter-section {
            margin-bottom: 30px;
        }
        
        .filter-section h3 {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: #2c3e50;
            padding-bottom: 10px;
            border-bottom: 2px solid #f8f9fa;
        }
        
        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .filter-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .filter-option:hover {
            background: #f8f9fa;
        }
        
        .filter-option.active {
            background: #3498db;
            color: white;
        }
        
        .filter-option input[type="checkbox"] {
            margin: 0;
        }
        
        .filter-button {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            width: 100%;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .filter-button:hover {
            background: #27ae60;
            transform: translateY(-2px);
        }
        
        .filter-button.reset {
            background: #95a5a6;
        }
        
        .filter-button.reset:hover {
            background: #7f8c8d;
        }
        
        .search-box {
            position: relative;
            margin-bottom: 20px;
        }
        
        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #95a5a6;
        }
        
        .deals-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .deals-sort {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .deals-sort select {
            padding: 10px 15px;
            border: 2px solid #ddd;
            border-radius: 5px;
            background: white;
            cursor: pointer;
        }
        
        .results-count {
            color: #666;
            font-size: 0.95rem;
        }
        
        .highlight-count {
            color: #3498db;
            font-weight: 600;
        }
        
        .deal-card-large {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            display: flex;
            margin-bottom: 25px;
        }
        
        .deal-card-large:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .deal-image {
            width: 250px;
            min-width: 250px;
            position: relative;
            overflow: hidden;
        }
        
        .deal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .deal-card-large:hover .deal-image img {
            transform: scale(1.05);
        }
        
        .deal-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
        
        .deal-content {
            padding: 25px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .deal-title {
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: #2c3e50;
            line-height: 1.4;
        }
        
        .deal-business {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            color: #666;
        }
        
        .deal-business-logo {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .deal-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            flex: 1;
        }
        
        .deal-meta-large {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 0.9rem;
        }
        
        .meta-item i {
            color: #3498db;
        }
        
        .expiry-warning {
            color: #e74c3c !important;
            font-weight: 600;
        }
        
        .deal-actions {
            display: flex;
            gap: 15px;
        }
        
        .btn-save {
            background: #f8f9fa;
            color: #666;
            border: 1px solid #ddd;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-save:hover {
            background: #e9ecef;
        }
        
        .btn-save.saved {
            background: #ffeaa7;
            color: #856404;
            border-color: #fdcb6e;
        }
        
        .no-deals {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 10px;
            grid-column: 1 / -1;
        }
        
        .no-deals i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
            flex-wrap: wrap;
        }
        
        .page-link {
            padding: 10px 16px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #555;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .page-link:hover,
        .page-link.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        .page-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .sidebar-widget {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .widget-title {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: #2c3e50;
            padding-bottom: 10px;
            border-bottom: 2px solid #f8f9fa;
        }
        
        .widget-deal {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            display: block;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s;
        }
        
        .widget-deal:hover {
            transform: translateX(5px);
            color: #3498db;
        }
        
        .widget-deal:last-child {
            border-bottom: none;
        }
        
        .widget-deal-title {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 0.95rem;
        }
        
        .widget-deal-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: #95a5a6;
        }
        
        .expiry-tag {
            display: inline-block;
            padding: 3px 8px;
            background: #ffebee;
            color: #c62828;
            border-radius: 3px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .active-filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        
        .active-filter {
            background: #e3f2fd;
            color: #1976d2;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .remove-filter {
            cursor: pointer;
            font-weight: bold;
        }
        
        @media (max-width: 1024px) {
            .deals-container {
                grid-template-columns: 1fr;
            }
            
            .filter-sidebar {
                position: static;
                margin-bottom: 30px;
            }
            
            .deal-card-large {
                flex-direction: column;
            }
            
            .deal-image {
                width: 100%;
                height: 200px;
            }
        }
        
        @media (max-width: 768px) {
            .deals-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .deal-meta-large {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .deal-actions {
                width: 100%;
            }
        }
        
        @media (max-width: 480px) {
            .deal-content {
                padding: 20px;
            }
            
            .deal-title {
                font-size: 1.2rem;
            }
        }
    </style>
';
?>
<?php include 'includes/header1.php'; ?>

<div class="container" style="padding: 40px 20px;">
    <!-- Page Header -->
    <div class="deals-header">
        <div>
            <h1>All Deals in Abuja</h1>
            <p class="results-count">
                Showing <span class="highlight-count"><?php echo min($limit, count($deals)); ?></span> of 
                <span class="highlight-count"><?php echo $total_deals; ?></span> deals
                <?php if ($search): ?>
                    for "<span class="highlight-count"><?php echo htmlspecialchars($search); ?></span>"
                <?php endif; ?>
            </p>
        </div>
        
        <div class="deals-sort">
            <label for="sort">Sort by:</label>
            <select id="sort" onchange="updateSort(this.value)">
                <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                <option value="expiring" <?php echo $sort == 'expiring' ? 'selected' : ''; ?>>Expiring Soon</option>
                <option value="popular" <?php echo $sort == 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                <option value="discount" <?php echo $sort == 'discount' ? 'selected' : ''; ?>>Highest Discount</option>
                <option value="oldest" <?php echo $sort == 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
            </select>
        </div>
    </div>
    
    <!-- Active Filters -->
    <?php if ($search || $category_id || $discount_type): ?>
    <div class="active-filters">
        <span style="color: #666; font-size: 0.9rem;">Active filters:</span>
        <?php if ($search): ?>
        <div class="active-filter">
            Search: "<?php echo htmlspecialchars($search); ?>"
            <span class="remove-filter" onclick="removeFilter('search')">&times;</span>
        </div>
        <?php endif; ?>
        
        <?php if ($category_id && isset($categories[$category_id-1])): ?>
        <div class="active-filter">
            Category: <?php echo htmlspecialchars($categories[$category_id-1]['name']); ?>
            <span class="remove-filter" onclick="removeFilter('category')">&times;</span>
        </div>
        <?php endif; ?>
        
        <?php if ($discount_type): ?>
        <div class="active-filter">
            Type: <?php echo ucfirst($discount_type); ?>
            <span class="remove-filter" onclick="removeFilter('discount_type')">&times;</span>
        </div>
        <?php endif; ?>
        
        <a href="deals.php" class="active-filter" style="background: #ffebee; color: #c62828;">
            <i class="fas fa-times"></i> Clear All
        </a>
    </div>
    <?php endif; ?>
    
    <div class="deals-container">
        <!-- Sidebar Filters -->
        <div class="filter-sidebar">
            <!-- Search -->
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" 
                       id="searchInput" 
                       placeholder="Search deals..." 
                       value="<?php echo htmlspecialchars($search); ?>"
                       onkeyup="if(event.keyCode===13) applyFilters()">
            </div>
            
            <!-- Categories -->
            <div class="filter-section">
                <h3><i class="fas fa-list"></i> Categories</h3>
                <div class="filter-options">
                    <div class="filter-option <?php echo !$category_id ? 'active' : ''; ?>" 
                         onclick="setCategory(0)">
                        <input type="radio" name="category" id="cat_all" 
                               <?php echo !$category_id ? 'checked' : ''; ?>>
                        <label for="cat_all" style="cursor: pointer;">All Categories</label>
                    </div>
                    
                    <?php foreach ($categories as $category): ?>
                    <div class="filter-option <?php echo $category_id == $category['id'] ? 'active' : ''; ?>" 
                         onclick="setCategory(<?php echo $category['id']; ?>)">
                        <input type="radio" name="category" id="cat_<?php echo $category['id']; ?>"
                               <?php echo $category_id == $category['id'] ? 'checked' : ''; ?>>
                        <label for="cat_<?php echo $category['id']; ?>" style="cursor: pointer;">
                            <i class="<?php echo $category['icon_class']; ?>"></i>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Discount Type -->
            <div class="filter-section">
                <h3><i class="fas fa-percentage"></i> Discount Type</h3>
                <div class="filter-options">
                    <div class="filter-option <?php echo !$discount_type ? 'active' : ''; ?>" 
                         onclick="setDiscountType('')">
                        <input type="radio" name="discount_type" id="type_all" 
                               <?php echo !$discount_type ? 'checked' : ''; ?>>
                        <label for="type_all" style="cursor: pointer;">All Types</label>
                    </div>
                    
                    <div class="filter-option <?php echo $discount_type == 'percentage' ? 'active' : ''; ?>" 
                         onclick="setDiscountType('percentage')">
                        <input type="radio" name="discount_type" id="type_percentage"
                               <?php echo $discount_type == 'percentage' ? 'checked' : ''; ?>>
                        <label for="type_percentage" style="cursor: pointer;">
                            <i class="fas fa-percent"></i> Percentage Off
                        </label>
                    </div>
                    
                    <div class="filter-option <?php echo $discount_type == 'fixed' ? 'active' : ''; ?>" 
                         onclick="setDiscountType('fixed')">
                        <input type="radio" name="discount_type" id="type_fixed"
                               <?php echo $discount_type == 'fixed' ? 'checked' : ''; ?>>
                        <label for="type_fixed" style="cursor: pointer;">
                            <i class="fas fa-money-bill-wave"></i> Fixed Amount
                        </label>
                    </div>
                    
                    <div class="filter-option <?php echo $discount_type == 'special' ? 'active' : ''; ?>" 
                         onclick="setDiscountType('special')">
                        <input type="radio" name="discount_type" id="type_special"
                               <?php echo $discount_type == 'special' ? 'checked' : ''; ?>>
                        <label for="type_special" style="cursor: pointer;">
                            <i class="fas fa-star"></i> Special Offers
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <button class="filter-button" onclick="applyFilters()">
                <i class="fas fa-filter"></i> Apply Filters
            </button>
            <button class="filter-button reset" onclick="resetFilters()">
                <i class="fas fa-redo"></i> Reset Filters
            </button>
        </div>
        
        <!-- Main Content -->
        <div class="deals-content">
            <?php if (empty($deals)): ?>
                <div class="no-deals">
                    <i class="fas fa-tag"></i>
                    <h3>No deals found</h3>
                    <p>
                        <?php if ($search || $category_id || $discount_type): ?>
                            Try adjusting your filters or search terms.
                        <?php else: ?>
                            No active deals available at the moment. Check back soon!
                        <?php endif; ?>
                    </p>
                    <a href="deals.php" class="btn-primary" style="margin-top: 20px;">
                        <i class="fas fa-redo"></i> View All Deals
                    </a>
                </div>
            <?php else: ?>
                <!-- Deals List -->
                <?php foreach ($deals as $deal): ?>
                <div class="deal-card-large">
                    <div class="deal-image">
                        <img src="<?php echo $deal['image_url'] ?: 'assets/images/default-deal.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($deal['title']); ?>">
                        <div class="deal-badge">
                            <?php if ($deal['discount_type'] === 'percentage'): ?>
                                <?php echo $deal['discount_value']; ?>% OFF
                            <?php elseif ($deal['discount_type'] === 'fixed'): ?>
                                ₦<?php echo number_format($deal['discount_value'], 2); ?> OFF
                            <?php else: ?>
                                SPECIAL OFFER
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="deal-content">
                        <h2 class="deal-title">
                            <a href="deal.php?id=<?php echo $deal['id']; ?>" style="color: inherit; text-decoration: none;">
                                <?php echo htmlspecialchars($deal['title']); ?>
                            </a>
                        </h2>
                        
                        <div class="deal-business">
                            <img src="<?php echo $deal['logo'] ? 'uploads/' . $deal['logo'] : 'assets/images/default-logo.png'; ?>" 
                                 alt="<?php echo htmlspecialchars($deal['business_name']); ?>"
                                 class="deal-business-logo">
                            <span><?php echo htmlspecialchars($deal['business_name']); ?></span>
                        </div>
                        
                        <p class="deal-description">
                            <?php 
                            $description = strip_tags($deal['description']);
                            echo strlen($description) > 200 ? substr($description, 0, 200) . '...' : $description;
                            ?>
                        </p>
                        
                        <div class="deal-meta-large">
                            <div class="meta-item">
                                <i class="fas fa-tag"></i>
                                <span><?php echo $deal['category_name'] ?: 'Uncategorized'; ?></span>
                            </div>
                            
                            <div class="meta-item <?php echo $deal['days_left'] <= 3 ? 'expiry-warning' : ''; ?>">
                                <i class="far fa-clock"></i>
                                <span>
                                    <?php if ($deal['days_left'] == 0): ?>
                                        Expires today!
                                    <?php elseif ($deal['days_left'] == 1): ?>
                                        1 day left
                                    <?php else: ?>
                                        <?php echo $deal['days_left']; ?> days left
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <div class="meta-item">
                                <i class="fas fa-fire"></i>
                                <span><?php echo $deal['clicks']; ?> clicks</span>
                            </div>
                            
                            <?php if ($deal['original_price']): ?>
                            <div class="meta-item">
                                <i class="fas fa-tag"></i>
                                <span>Was: ₦<?php echo number_format($deal['original_price'], 2); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="deal-actions">
                            <a href="deal.php?id=<?php echo $deal['id']; ?>" class="btn-primary">
                                <i class="fas fa-external-link-alt"></i> View Deal
                            </a>
                            <button class="btn-save" onclick="saveDeal(<?php echo $deal['id']; ?>)">
                                <i class="far fa-bookmark"></i> Save
                            </button>
                            <button class="btn-save" onclick="shareDeal(<?php echo $deal['id']; ?>)">
                                <i class="fas fa-share-alt"></i> Share
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => 1])); ?>" 
                           class="page-link">
                            <i class="fas fa-angle-double-left"></i> First
                        </a>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" 
                           class="page-link">
                            <i class="fas fa-angle-left"></i> Prev
                        </a>
                    <?php endif; ?>
                    
                    <?php
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    
                    if ($start_page > 1) {
                        echo '<span style="padding: 10px 16px; color: #666;">...</span>';
                    }
                    
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                           class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    if ($end_page < $total_pages) {
                        echo '<span style="padding: 10px 16px; color: #666;">...</span>';
                    }
                    ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" 
                           class="page-link">
                            Next <i class="fas fa-angle-right"></i>
                        </a>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $total_pages])); ?>" 
                           class="page-link">
                            Last <i class="fas fa-angle-double-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
                
                <div style="text-align: center; margin-top: 10px; color: #666; font-size: 0.9rem;">
                    Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Sidebar Widgets -->
<div class="container" style="padding: 0 20px 40px;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 40px;">
        <!-- Popular Deals Widget -->
        <?php if (!empty($popular_deals)): ?>
        <div class="sidebar-widget">
            <h3 class="widget-title"><i class="fas fa-fire"></i> Popular Deals</h3>
            <?php foreach ($popular_deals as $popular_deal): ?>
            <a href="deal.php?id=<?php echo $popular_deal['id']; ?>" class="widget-deal">
                <div class="widget-deal-title"><?php echo htmlspecialchars($popular_deal['title']); ?></div>
                <div class="widget-deal-meta">
                    <span><?php echo $popular_deal['business_name']; ?></span>
                    <span><?php echo $popular_deal['discount_value']; ?><?php echo $popular_deal['discount_type'] === 'percentage' ? '%' : '₦'; ?></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- Expiring Soon Widget -->
        <?php if (!empty($expiring_deals)): ?>
        <div class="sidebar-widget">
            <h3 class="widget-title"><i class="fas fa-clock"></i> Expiring Soon</h3>
            <?php foreach ($expiring_deals as $expiring_deal): 
                $days_left = floor((strtotime($expiring_deal['expiry_date']) - time()) / (60 * 60 * 24));
            ?>
            <a href="deal.php?id=<?php echo $expiring_deal['id']; ?>" class="widget-deal">
                <div class="widget-deal-title"><?php echo htmlspecialchars($expiring_deal['title']); ?></div>
                <div class="widget-deal-meta">
                    <span><?php echo $expiring_deal['business_name']; ?></span>
                    <span class="expiry-tag">
                        <?php if ($days_left == 0): ?>
                            TODAY
                        <?php elseif ($days_left == 1): ?>
                            1 DAY
                        <?php else: ?>
                            <?php echo $days_left; ?> DAYS
                        <?php endif; ?>
                    </span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- Newsletter Widget -->
        <div class="sidebar-widget">
            <h3 class="widget-title"><i class="fas fa-bell"></i> Get Deal Alerts</h3>
            <p style="color: #666; margin-bottom: 15px; font-size: 0.95rem;">
                Never miss a deal! Get notified when new discounts are added.
            </p>
            <form id="alertForm" style="margin-top: 20px;">
                <input type="email" 
                       placeholder="Your email address" 
                       style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px;">
                <button type="submit" class="btn-primary" style="width: 100%; padding: 10px;">
                    <i class="fas fa-bell"></i> Subscribe to Alerts
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<?php echo $page_styles; ?>

<script>
    // Filter functions
    let currentCategory = <?php echo $category_id ?: 'null'; ?>;
    let currentDiscountType = '<?php echo $discount_type; ?>';
    let currentSearch = '<?php echo htmlspecialchars($search, ENT_QUOTES); ?>';
    let currentSort = '<?php echo $sort; ?>';
    let currentPage = <?php echo $page; ?>;
    
    function setCategory(categoryId) {
        currentCategory = categoryId;
    }
    
    function setDiscountType(type) {
        currentDiscountType = type;
    }
    
    function updateSort(sort) {
        currentSort = sort;
        applyFilters();
    }
    
    function applyFilters() {
        const search = document.getElementById('searchInput').value.trim();
        const params = new URLSearchParams();
        
        if (search) params.set('search', search);
        if (currentCategory) params.set('category', currentCategory);
        if (currentDiscountType) params.set('discount_type', currentDiscountType);
        if (currentSort !== 'newest') params.set('sort', currentSort);
        
        // Reset to page 1 when applying new filters
        params.set('page', 1);
        
        window.location.href = 'deals.php?' + params.toString();
    }
    
    function resetFilters() {
        window.location.href = 'deals.php';
    }
    
    function removeFilter(filterType) {
        const params = new URLSearchParams(window.location.search);
        params.delete(filterType);
        params.set('page', 1);
        window.location.href = 'deals.php?' + params.toString();
    }
    
    // Save deal functionality
    function saveDeal(dealId) {
        if (!<?php echo Auth::isLoggedIn() && Auth::getUserType() === 'user' ? 'true' : 'false'; ?>) {
            showLoginPrompt();
            return;
        }
        
        const button = event.target.closest('.btn-save');
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        button.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
            button.innerHTML = '<i class="fas fa-bookmark"></i> Saved';
            button.classList.add('saved');
            button.disabled = false;
            
            // Show success message
            showMessage('Deal saved to your favorites!', 'success');
        }, 1000);
    }
    
    // Share deal functionality
    function shareDeal(dealId) {
        const dealTitle = encodeURIComponent(document.querySelector('.deal-title').textContent);
        const shareUrl = `${window.location.origin}/linkale/deal.php?id=${dealId}`;
        
        if (navigator.share) {
            navigator.share({
                title: 'Check out this deal on Linkale!',
                text: dealTitle,
                url: shareUrl
            });
        } else {
            // Fallback: Copy to clipboard
            navigator.clipboard.writeText(shareUrl).then(() => {
                showMessage('Link copied to clipboard!', 'success');
            });
        }
    }
    
    function showLoginPrompt() {
        if (confirm('You need to be logged in to save deals. Would you like to login now?')) {
            window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname);
        }
    }
    
    function showMessage(message, type) {
        const alert = document.createElement('div');
        alert.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${type === 'success' ? '#27ae60' : '#e74c3c'};
            color: white;
            border-radius: 5px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            animation: slideIn 0.3s ease;
        `;
        alert.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            ${message}
        `;
        document.body.appendChild(alert);
        
        setTimeout(() => {
            alert.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => alert.remove(), 300);
        }, 3000);
    }
    
    // Add CSS for animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
    
    // Handle alert form submission
    document.getElementById('alertForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;
        
        if (!validateEmail(email)) {
            showMessage('Please enter a valid email address.', 'error');
            return;
        }
        
        // Simulate subscription
        const button = this.querySelector('button');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
        button.disabled = true;
        
        setTimeout(() => {
            button.innerHTML = '<i class="fas fa-check"></i> Subscribed!';
            showMessage('You will now receive deal alerts!', 'success');
            this.reset();
            
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 2000);
        }, 1500);
    });
    
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Initialize tooltips
    document.querySelectorAll('.btn-save').forEach(button => {
        button.title = 'Save to favorites';
    });
    
    document.querySelectorAll('.btn-save + .btn-save').forEach(button => {
        button.title = 'Share this deal';
    });
    
    // Auto-scroll to top on page change
    document.querySelectorAll('.page-link').forEach(link => {
        link.addEventListener('click', function(e) {
            if (!this.classList.contains('disabled')) {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    });
</script>
<?php
include 'db/db.php';
include 'includes/header.php';

// Get query parameters
$search = isset($_GET['search']) ? $_GET['search'] : "";
$sort   = isset($_GET['sort']) ? $_GET['sort'] : "latest";
$limit  = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$start = ($page - 1) * $limit;

// Build ORDER BY
$order = "id DESC";
if($sort=="az") $order="first_name ASC";
if($sort=="za") $order="first_name DESC";

// Build WHERE clause
$where = "";
if($search!=""){
    $where = "WHERE first_name LIKE '%$search%' 
            OR last_name LIKE '%$search%' 
            OR email LIKE '%$search%' 
            OR contact_no LIKE '%$search%'";
}

// Total records
$count_sql = "SELECT COUNT(*) as total FROM customers $where";
$count_result = $conn->query($count_sql);
$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

// Get current page records
$sql = "SELECT * FROM customers $where ORDER BY $order LIMIT $start, $limit";
$result = $conn->query($sql);
?>

<div class="d-flex justify-content-between mb-3">
    <a href="db/add.php" class="btn btn-primary">Add New Customer</a>

    <form method="GET" class="d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Search name, email, contact" value="<?= htmlspecialchars($search) ?>">

        <select name="sort" class="form-control me-2">
            <option value="latest" <?= $sort=='latest'?'selected':'' ?>>Latest</option>
            <option value="az" <?= $sort=='az'?'selected':'' ?>>A-Z</option>
            <option value="za" <?= $sort=='za'?'selected':'' ?>>Z-A</option>
        </select>

        <select name="limit" class="form-control me-2">
            <option value="5" <?= $limit==5?'selected':'' ?>>5 per page</option>
            <option value="10" <?= $limit==10?'selected':'' ?>>10 per page</option>
            <option value="15" <?= $limit==15?'selected':'' ?>>15 per page</option>
        </select>

        <button class="btn btn-success me-2">Search</button>
        <a href="index.php" class="btn btn-secondary">Reset</a>
    </form>
</div>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success">
    <?php
        if($_GET['success']=="added") echo "Customer Added Successfully";
        if($_GET['success']=="updated") echo "Customer Updated Successfully";
        if($_GET['success']=="deleted") echo "Customer Deleted Successfully";
    ?>
</div>
<?php endif; ?>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Code</th>
            <th>Full Name</th>
            <th>Gender</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Birthday</th>
            <th>Status</th>
            <th width="150">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if($result->num_rows>0): ?>
            <?php while($row=$result->fetch_assoc()): ?>
            <tr>


                <td><?= $row['customer_code'] ?></td>
                <td><?= $row['first_name']." ".$row['last_name'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['contact_no'] ?></td>
                <td><?= $row['address'] ?></td>
                <td><?= $row['birthday'] ?></td>

               
             <!-- Active/Inactive status -->
                <td>
                    <div class="dropdown">
                        <button class="btn btn-sm <?= $row['status']=='Active'?'btn-success':'btn-danger' ?> dropdown-toggle" type="button" id="statusDropdown<?= $row['id'] ?>" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= $row['status'] ?>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="statusDropdown<?= $row['id'] ?>">
                            <?php if($row['status'] != 'Active'): ?>
                            <li>
                                <form method="POST" action="db/customer_status.php" class="m-0 p-0">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="status" value="Active">
                                    <button type="submit" class="dropdown-item">Active</button>
                                </form>
                            </li>
                            <?php endif; ?>
                            <?php if($row['status'] != 'Inactive'): ?>
                            <li>
                                <form method="POST" action="db/customer_status.php" class="m-0 p-0">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="status" value="Inactive">
                                    <button type="submit" class="dropdown-item">Inactive</button>
                                </form>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </td>

                <td>
                    <a href="db/edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="db/delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this customer?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="10" class="text-center">No customers found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Pagination -->
<nav>
    <ul class="pagination">
        <?php for($i=1;$i<=$total_pages;$i++): ?>
        <li class="page-item <?= $i==$page?'active':'' ?>">
            <a class="page-link" href="?page=<?= $i ?>&search=<?= htmlspecialchars($search) ?>&sort=<?= $sort ?>&limit=<?= $limit ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
    </ul>
</nav>

<?php include 'includes/footer.php'; ?>
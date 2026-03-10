

<style>
.filter-bar{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    margin:20px 0;
    background:#fff;
    padding:10px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}
.filter-bar input,
.filter-bar select,
.filter-bar button{
    padding:8px 12px;
    border-radius:5px;
    border:1px solid #ccc;
}
.filter-bar button{
    background:#ff5722;
    color:#fff;
    margin-left:460px;
    border:none;
    cursor:pointer;
}
</style>

<!-- 🔍 FILTER / SEARCH / SORT -->
<form method="GET" class="filter-bar">

<input type="text"
       name="search"
       placeholder="Search food..."
       value="<?= htmlspecialchars($search) ?>">

<select name="category">
<option value="">All Categories</option>
<?php
$cats = mysqli_query($conn,"SELECT DISTINCT category FROM products");
while($c=mysqli_fetch_assoc($cats)){
    $sel = ($selectedCategory==$c['category']) ? "selected" : "";
    echo "<option $sel>{$c['category']}</option>";
}
?>
</select>

<select name="sort">
<option value="">Sort By</option>
<option value="price_low"  <?= $sort=='price_low'?'selected':'' ?>>Price: Low → High</option>
<option value="price_high" <?= $sort=='price_high'?'selected':'' ?>>Price: High → Low</option>
<option value="expiry"     <?= $sort=='expiry'?'selected':'' ?>>Expiry Soon</option>
</select>

<button type="submit">Apply</button>

</form>

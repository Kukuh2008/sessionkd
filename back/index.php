<form method="GET" action="" class="search-box">
            <input type="text" name="keyword" placeholder="Cari pembeli..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
            <button type="submit" class="btn">Cari</button>
        </form>


        <form method="GET" action="search-box">
            <input type="text" name="keyword" placeholder="Cari barang..." value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
            <button type="submit">Cari</button>
        </form>
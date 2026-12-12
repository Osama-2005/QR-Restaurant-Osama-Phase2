<?php
/*
 * MenuItem.php
 * Reads the menu from the database.
 * Used by US-01 (View Menu).
 */
class MenuItem
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Available items grouped by category: ['Category name' => [items...]]
    public function getMenuByCategory(): array
    {
        // Unavailable items are filtered out here, so they never reach the page
        $stmt = $this->db->prepare(
            'SELECT m.id, m.name, m.description, m.price, c.name AS category_name
             FROM menu_items m
             JOIN categories c ON c.id = m.category_id
             WHERE m.is_available = 1
             ORDER BY c.sort_order, m.name'
        );
        $stmt->execute();

        // The rows are already sorted, so the groups keep the same order
        $menu = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $item) {
            $menu[$item['category_name']][] = $item;
        }

        return $menu;
    }
}

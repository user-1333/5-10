<?php
class Meal{
    private string $name;
    private int $price;

    public function __construct(string $name, int $price){
        $this->name = $name;
        $this->price = $price;
        return;
    }
    public function __toString():string{
        return "Meal(name={$this->name} price={$this->price})";
    }
    public function getPrice(){
        return $this->price;
    }

}
class Order{
    private array $meals = [];
    public function __toString(){
        if (!$this->meals) return 'Order(empty)';
        return implode("\n", array_map('strval', $this->meals));
    }
    public function mealadd(Meal $meal){
        $this->meals[] = $meal; 
        return $this;
    }
    public function getTotalPrice(){
        $total = 0;
        foreach ($this->meals as $value){
            $total += $value->getPrice();
        }
        return $total;
    }
}
class Customer{
    private string $name;
    private Order $order;
    public function __construct(string $name,Order $order){
        $this->name = $name;
        $this->order = $order;
    }
    public function __toString(){
        return "{$this->name}\n{$this->order}\n---\n";
    }
    public function placeOrder(){
        echo "{$this->name}様が注文が確定しました。";
    }
}
// ==== 超シンプルな“手作りテスト” ====
function ok($cond, string $label) {
    echo ($cond ? "✔" : "✖") . " {$label}\n";
}

// Meal
$m = new Meal('aaaa', 10000);
ok((string)$m === 'Meal(name=aaaa price=10000)', 'Meal::__toString');
ok($m->getPrice() === 10000, 'Meal::getPrice');

// Order
$o = (new Order())
    ->mealadd(new Meal('aaaa', 10000))
    ->mealadd(new Meal('bbbb', 200));

ok($o->getTotalPrice() === 10200, 'Order::getTotalPrice');
$expectedOrder = "Meal(name=aaaa price=10000)\nMeal(name=bbbb price=200)";
ok((string)$o === $expectedOrder, 'Order::__toString (複数行)');

// Customer
$c = new Customer('Taro', $o);
$expectedCustomer = "Taro\n{$expectedOrder}\n---\n";
ok((string)$c === $expectedCustomer, 'Customer::__toString');

// placeOrder の出力テスト（出力をキャプチャ）
ob_start();
$c->placeOrder();
$out = ob_get_clean();
ok($out === 'Taro様が注文が確定しました。', 'Customer::placeOrder 出力');

// 結果
// ✔ Meal::__toString
// ✔ Meal::getPrice
// ✔ Order::getTotalPrice
// ✔ Order::__toString (複数行)
// ✔ Customer::__toString
// ✔ Customer::placeOrder 出力
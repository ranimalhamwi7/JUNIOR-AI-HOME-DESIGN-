<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PriceItem;

class PriceItemSeeder extends Seeder
{
    public function run(): void
    {
        // Prices are approximate Syrian market estimates in USD.
        // Base prices represent medium quality.

        $items = [

            // BEDROOM
            ['Single Bed', 'bedroom', 'piece', 100, 180, ['single bed', 'one person bed']],
            ['Double Bed', 'bedroom', 'piece', 180, 350, ['double bed', 'king bed']],
            ['Kids Bed', 'bedroom', 'piece', 90, 200, ['children bed']],
            ['Bunk Bed', 'bedroom', 'piece', 180, 400, ['double deck bed']],
            ['Single Mattress', 'bedroom', 'piece', 50, 120, ['single mattress']],
            ['Double Mattress', 'bedroom', 'piece', 100, 250, ['double mattress']],
            ['Two Door Wardrobe', 'bedroom', 'piece', 120, 250, ['small wardrobe']],
            ['Three Door Wardrobe', 'bedroom', 'piece', 200, 400, ['wardrobe']],
            ['Four Door Wardrobe', 'bedroom', 'piece', 300, 600, ['large wardrobe']],
            ['Bedside Table', 'bedroom', 'piece', 35, 90, ['nightstand']],
            ['Bedroom Dresser', 'bedroom', 'piece', 80, 180, ['vanity table']],
            ['Bedroom Mirror', 'bedroom', 'piece', 20, 80, ['bedroom mirror']],
            ['Drawer Cabinet', 'bedroom', 'piece', 70, 160, ['chest of drawers']],
            ['Complete Bedroom Set', 'bedroom', 'set', 450, 800, ['bedroom furniture set']],
            ['Pillows', 'bedroom', 'piece', 5, 25, ['sleeping pillow']],
            ['Blanket', 'bedroom', 'piece', 15, 60, ['bed cover']],
            ['Bed Sheets Set', 'bedroom', 'set', 15, 50, ['bedding set']],

            // LIVING ROOM
            ['Two Seater Sofa', 'living_room', 'piece', 130, 250, ['small sofa']],
            ['Three Seater Sofa', 'living_room', 'piece', 180, 350, ['sofa']],
            ['Sofa Set', 'living_room', 'set', 350, 700, ['living room sofa set']],
            ['Corner Sofa', 'living_room', 'piece', 350, 700, ['L shaped sofa']],
            ['Armchair', 'living_room', 'piece', 60, 150, ['single chair']],
            ['Coffee Table', 'living_room', 'piece', 50, 130, ['center table']],
            ['Side Table', 'living_room', 'piece', 25, 70, ['small table']],
            ['TV Stand', 'living_room', 'piece', 70, 180, ['TV cabinet']],
            ['Living Room Bookcase', 'living_room', 'piece', 100, 250, ['bookshelf']],
            ['Small Rug', 'living_room', 'piece', 35, 90, ['small carpet']],
            ['Medium Rug', 'living_room', 'piece', 70, 180, ['medium carpet']],
            ['Large Rug', 'living_room', 'piece', 120, 300, ['large carpet']],
            ['Curtains', 'living_room', 'meter', 8, 25, ['window curtains']],
            ['Nested Coffee Tables', 'living_room', 'set', 60, 150, ['nesting tables']],
            ['Wall Shelves', 'living_room', 'piece', 20, 80, ['floating shelves']],

            // DINING ROOM
            ['Dining Table with 4 Chairs', 'dining', 'set', 180, 350, ['small dining set']],
            ['Dining Table with 6 Chairs', 'dining', 'set', 300, 550, ['dining set']],
            ['Dining Table with 8 Chairs', 'dining', 'set', 450, 800, ['large dining set']],
            ['Dining Chair', 'dining', 'piece', 25, 65, ['dining room chair']],
            ['Dining Cabinet', 'dining', 'piece', 120, 300, ['buffet cabinet']],
            ['Extendable Dining Table', 'dining', 'piece', 180, 400, ['extendable table']],

            // KITCHEN
            ['MDF Kitchen Cabinets', 'kitchen', 'linear_meter', 150, 280, ['MDF kitchen']],
            ['Aluminum Kitchen Cabinets', 'kitchen', 'linear_meter', 120, 250, ['aluminum kitchen']],
            ['Solid Wood Kitchen Cabinets', 'kitchen', 'linear_meter', 250, 450, ['wooden kitchen']],
            ['Kitchen Countertop', 'kitchen', 'linear_meter', 35, 90, ['kitchen worktop']],
            ['Stainless Steel Sink', 'kitchen', 'piece', 35, 100, ['kitchen sink']],
            ['Kitchen Faucet', 'kitchen', 'piece', 18, 60, ['kitchen tap']],
            ['Kitchen Table', 'kitchen', 'piece', 50, 130, ['preparation table']],
            ['Kitchen Shelf', 'kitchen', 'piece', 15, 50, ['kitchen storage shelf']],
            ['Kitchen Waste Bin', 'kitchen', 'piece', 8, 30, ['trash bin']],
            ['Kitchen Utensils Set', 'kitchen', 'set', 30, 100, ['cooking utensils']],
            ['Dinnerware Set', 'kitchen', 'set', 25, 90, ['plates set']],
            ['Glassware Set', 'kitchen', 'set', 10, 40, ['drinking glasses']],
            ['Cutlery Set', 'kitchen', 'set', 12, 45, ['spoons and forks']],

            // APPLIANCES
            ['Refrigerator', 'appliances', 'piece', 667, 1210, ['fridge']],
            ['Washing Machine', 'appliances', 'piece', 370, 564, ['washer']],
            ['Clothes Dryer', 'appliances', 'piece', 300, 650, ['dryer']],
            ['Dishwasher', 'appliances', 'piece', 250, 600, ['dish washer']],
            ['Electric Oven', 'appliances', 'piece', 120, 350, ['electric oven']],
            ['Gas Oven', 'appliances', 'piece', 100, 300, ['gas cooker']],
            ['Microwave', 'appliances', 'piece', 60, 180, ['microwave oven']],
            ['Kitchen Hood', 'appliances', 'piece', 40, 150, ['extractor hood']],
            ['Air Conditioner', 'appliances', 'piece', 250, 560, ['AC', 'air conditioning']],
            ['Electric Heater', 'appliances', 'piece', 40, 150, ['electric heating']],
            ['Gas Heater', 'appliances', 'piece', 60, 180, ['gas heating']],
            ['Electric Fan', 'appliances', 'piece', 20, 70, ['fan']],
            ['Television', 'appliances', 'piece', 204, 503, ['TV', 'smart TV']],
            ['Vacuum Cleaner', 'appliances', 'piece', 106, 350, ['vacuum']],
            ['Blender', 'appliances', 'piece', 20, 70, ['electric blender']],
            ['Coffee Machine', 'appliances', 'piece', 40, 180, ['coffee maker']],
            ['Electric Kettle', 'appliances', 'piece', 12, 40, ['kettle']],
            ['Clothes Iron', 'appliances', 'piece', 20, 70, ['iron']],
            ['Electric Water Heater', 'appliances', 'piece', 80, 150, ['water heater']],

            // BATHROOM
            ['Toilet', 'bathroom', 'piece', 55, 150, ['toilet bowl']],
            ['Bathroom Sink', 'bathroom', 'piece', 40, 120, ['wash basin']],
            ['Bathroom Vanity Cabinet', 'bathroom', 'piece', 80, 220, ['vanity unit']],
            ['Basin Faucet', 'bathroom', 'piece', 18, 60, ['bathroom tap']],
            ['Shower Mixer', 'bathroom', 'piece', 25, 100, ['shower faucet']],
            ['Shower Cabin', 'bathroom', 'piece', 120, 350, ['shower enclosure']],
            ['Bathtub', 'bathroom', 'piece', 150, 450, ['bath']],
            ['Bathroom Mirror', 'bathroom', 'piece', 20, 80, ['mirror']],
            ['Solar Water Heater', 'bathroom', 'piece', 250, 600, ['solar heater']],
            ['Towel Holder', 'bathroom', 'piece', 8, 30, ['towel rack']],
            ['Bathroom Accessories Set', 'bathroom', 'set', 20, 70, ['bathroom accessories']],

            // CONSTRUCTION
            ['Cement', 'construction', 'bag', 4, 7, ['cement bag']],
            ['Reinforcement Steel', 'construction', 'ton', 600, 750, ['steel bars', 'rebar']],
            ['Concrete Block', 'construction', 'piece', 0.35, 0.65, ['building block']],
            ['Construction Sand', 'construction', 'cubic_meter', 12, 25, ['sand']],
            ['Gravel', 'construction', 'cubic_meter', 15, 30, ['crushed stone']],
            ['Gypsum', 'construction', 'bag', 4, 10, ['plaster gypsum']],
            ['AAC Block', 'construction', 'piece', 1, 3, ['lightweight block']],
            ['Waterproofing Material', 'construction', 'square_meter', 4, 12, ['waterproof insulation']],
            ['Thermal Insulation', 'construction', 'square_meter', 5, 18, ['heat insulation']],
            ['Construction Timber', 'construction', 'cubic_meter', 100, 250, ['formwork wood']],
            ['Steel Mesh', 'construction', 'square_meter', 3, 8, ['reinforcement mesh']],

            // FLOORING AND WALL FINISHING
            ['Ceramic Floor Tiles', 'finishing', 'square_meter', 6, 12, ['ceramic tiles']],
            ['Ceramic Wall Tiles', 'finishing', 'square_meter', 5, 12, ['wall tiles']],
            ['Porcelain Tiles', 'finishing', 'square_meter', 9, 20, ['porcelain']],
            ['Marble Flooring', 'finishing', 'square_meter', 22, 60, ['natural marble']],
            ['Granite Flooring', 'finishing', 'square_meter', 25, 70, ['granite']],
            ['Parquet Flooring', 'finishing', 'square_meter', 14, 35, ['wood flooring']],
            ['Interior Paint', 'finishing', 'square_meter', 3, 8, ['wall paint']],
            ['Wallpaper', 'finishing', 'square_meter', 5, 18, ['wall covering']],
            ['Wall Putty', 'finishing', 'square_meter', 1, 3, ['wall filler']],
            ['Tile Adhesive', 'finishing', 'bag', 4, 14, ['tile glue']],
            ['Tile Grout', 'finishing', 'bag', 3, 10, ['grout']],
            ['Gypsum Board Ceiling', 'finishing', 'square_meter', 9, 18, ['false ceiling']],
            ['Decorative Wall Panels', 'finishing', 'square_meter', 15, 45, ['wall panels']],
            ['Natural Facade Stone', 'finishing', 'square_meter', 40, 75, ['natural stone']],
            ['Artificial Stone', 'finishing', 'square_meter', 20, 38, ['decorative stone']],

            // DOORS AND WINDOWS
            ['MDF Interior Door', 'doors_windows', 'piece', 80, 140, ['MDF door']],
            ['HDF Interior Door', 'doors_windows', 'piece', 120, 180, ['HDF door']],
            ['WPC Door', 'doors_windows', 'piece', 170, 260, ['waterproof door']],
            ['Solid Wood Door', 'doors_windows', 'piece', 220, 380, ['wooden door']],
            ['Steel Door', 'doors_windows', 'piece', 150, 400, ['metal door']],
            ['Standard Aluminum Window', 'doors_windows', 'square_meter', 45, 72, ['aluminum window']],
            ['Double Glazed Aluminum Window', 'doors_windows', 'square_meter', 65, 115, ['double glass window']],
            ['UPVC Window', 'doors_windows', 'square_meter', 55, 120, ['plastic window']],
            ['Door Handle', 'doors_windows', 'piece', 5, 25, ['handle']],
            ['Door Lock', 'doors_windows', 'piece', 8, 35, ['lock']],
            ['Window Glass', 'doors_windows', 'square_meter', 10, 35, ['glass panel']],

            // ELECTRICAL AND LIGHTING
            ['Electrical Wire 2.5mm', 'electrical', 'roll_100m', 14, 25, ['electric cable']],
            ['Electrical Wire 4mm', 'electrical', 'roll_100m', 22, 40, ['4mm wire']],
            ['Circuit Breaker', 'electrical', 'piece', 3.5, 15, ['breaker']],
            ['Electrical Distribution Board', 'electrical', 'piece', 18, 60, ['breaker panel']],
            ['Light Switch', 'electrical', 'piece', 1.5, 8, ['switch']],
            ['Electrical Socket', 'electrical', 'piece', 1.5, 8, ['power outlet']],
            ['Ceiling Chandelier', 'electrical', 'piece', 35, 180, ['chandelier']],
            ['LED Spotlight', 'electrical', 'piece', 3, 15, ['spotlight']],
            ['Table Lamp', 'electrical', 'piece', 15, 60, ['lamp']],
            ['LED Strip', 'electrical', 'meter', 2, 8, ['LED lighting']],
            ['Outdoor Light', 'electrical', 'piece', 15, 70, ['garden light']],

            // PLUMBING
            ['PPR Water Pipe', 'plumbing', 'meter', 0.9, 2.5, ['water pipe']],
            ['PVC Drainage Pipe', 'plumbing', 'meter', 1.3, 4, ['drain pipe']],
            ['Water Valve', 'plumbing', 'piece', 3, 15, ['shutoff valve']],
            ['Water Pump', 'plumbing', 'piece', 60, 180, ['pump']],
            ['Water Tank', 'plumbing', 'piece', 80, 250, ['storage tank']],
            ['Floor Drain', 'plumbing', 'piece', 5, 25, ['drain']],
            ['Tank Float Valve', 'plumbing', 'piece', 5, 20, ['float valve']],

            // OFFICE AND EXTRA FURNITURE
            ['Wooden Desk', 'other_furniture', 'piece', 80, 220, ['office desk']],
            ['Office Chair', 'other_furniture', 'piece', 45, 160, ['desk chair']],
            ['Filing Cabinet', 'other_furniture', 'piece', 70, 180, ['office cabinet']],
            ['Study Desk', 'other_furniture', 'piece', 60, 150, ['children desk']],
            ['Shoe Cabinet', 'other_furniture', 'piece', 40, 120, ['shoe rack']],
            ['Storage Shelves', 'other_furniture', 'piece', 25, 90, ['storage rack']],
            ['Bookshelf', 'other_furniture', 'piece', 50, 150, ['book storage']],

            // OUTDOOR
            ['Garden Furniture Set', 'outdoor', 'set', 120, 350, ['outdoor seating']],
            ['Garden Umbrella', 'outdoor', 'piece', 50, 180, ['patio umbrella']],
            ['Outdoor Chair', 'outdoor', 'piece', 20, 65, ['garden chair']],
            ['Plant Pot', 'outdoor', 'piece', 8, 40, ['flower pot']],
            ['Outdoor Tiles', 'outdoor', 'square_meter', 8, 22, ['garden tiles']],
            ['Metal Fence', 'outdoor', 'linear_meter', 20, 60, ['metal railing']],

            // DECORATION
            ['Wall Painting', 'decoration', 'piece', 10, 60, ['wall art']],
            ['Wall Clock', 'decoration', 'piece', 10, 45, ['clock']],
            ['Decorative Vase', 'decoration', 'piece', 8, 35, ['vase']],
            ['Indoor Plant', 'decoration', 'piece', 8, 45, ['house plant']],
            ['Decorative Mirror', 'decoration', 'piece', 25, 100, ['wall mirror']],
            ['Decorative Accessories Set', 'decoration', 'set', 15, 70, ['ornaments']],
            ['Decorative Wall Shelf', 'decoration', 'piece', 15, 60, ['wall shelf']],

            // LABOR AND SERVICES
            ['Painting Labor', 'labor', 'square_meter', 2, 5, ['painting work']],
            ['Ceramic Installation', 'labor', 'square_meter', 3, 7, ['tile installation']],
            ['Porcelain Installation', 'labor', 'square_meter', 5, 10, ['porcelain installation']],
            ['Electrical Installation', 'labor', 'square_meter', 5, 12, ['electrical work']],
            ['Plumbing Installation', 'labor', 'point', 10, 30, ['plumbing work']],
            ['Carpentry Labor', 'labor', 'work_day', 20, 50, ['carpenter']],
            ['Kitchen Installation', 'labor', 'job', 80, 200, ['kitchen fitting']],
            ['Furniture Assembly', 'labor', 'job', 20, 80, ['furniture installation']],
            ['Waterproofing Labor', 'labor', 'square_meter', 6, 15, ['waterproofing work']],
            ['Gypsum Board Installation', 'labor', 'square_meter', 4, 10, ['gypsum installation']],
            ['Demolition and Debris Removal', 'labor', 'job', 150, 350, ['demolition']],
            ['House Cleaning', 'labor', 'job', 20, 80, ['cleaning service']],
        ];


        // Arabic product names (Syrian dialect).
        $arabicNames = [
            'Single Bed' => 'تخت مفرد',
            'Double Bed' => 'تخت مجوز',
            'Kids Bed' => 'تخت أطفال',
            'Bunk Bed' => 'تخت طابقين',
            'Single Mattress' => 'فرشة مفرد',
            'Double Mattress' => 'فرشة مجوز',
            'Two Door Wardrobe' => 'خزانة تياب بابين',
            'Three Door Wardrobe' => 'خزانة تياب 3 أبواب',
            'Four Door Wardrobe' => 'خزانة تياب 4 أبواب',
            'Bedside Table' => 'كومودينا',
            'Bedroom Dresser' => 'تسريحة غرفة نوم',
            'Bedroom Mirror' => 'مراية غرفة نوم',
            'Drawer Cabinet' => 'خزانة أدراج',
            'Complete Bedroom Set' => 'غرفة نوم كاملة',
            'Pillows' => 'مخدات',
            'Blanket' => 'حرام',
            'Bed Sheets Set' => 'طقم شراشف',

            'Two Seater Sofa' => 'كنباية مقعدين',
            'Three Seater Sofa' => 'كنباية 3 مقاعد',
            'Sofa Set' => 'طقم كنبايات',
            'Corner Sofa' => 'كنباية زاوية',
            'Armchair' => 'فوتيه',
            'Coffee Table' => 'طاولة وسط',
            'Side Table' => 'طاولة جانبية',
            'TV Stand' => 'طاولة تلفزيون',
            'Living Room Bookcase' => 'مكتبة غرفة الجلوس',
            'Small Rug' => 'سجادة صغيرة',
            'Medium Rug' => 'سجادة وسط',
            'Large Rug' => 'سجادة كبيرة',
            'Curtains' => 'ستائر',
            'Nested Coffee Tables' => 'طاولات وسط متداخلة',
            'Wall Shelves' => 'رفوف حائط',

            'Dining Table with 4 Chairs' => 'طاولة سفرة مع 4 كراسي',
            'Dining Table with 6 Chairs' => 'طاولة سفرة مع 6 كراسي',
            'Dining Table with 8 Chairs' => 'طاولة سفرة مع 8 كراسي',
            'Dining Chair' => 'كرسي سفرة',
            'Dining Cabinet' => 'خزانة سفرة',
            'Extendable Dining Table' => 'طاولة سفرة قابلة للتمديد',

            'MDF Kitchen Cabinets' => 'خزائن مطبخ MDF',
            'Aluminum Kitchen Cabinets' => 'خزائن مطبخ ألمنيوم',
            'Solid Wood Kitchen Cabinets' => 'خزائن مطبخ خشب طبيعي',
            'Kitchen Countertop' => 'رخامة المطبخ',
            'Stainless Steel Sink' => 'مجلى ستانلس ستيل',
            'Kitchen Faucet' => 'حنفية مطبخ',
            'Kitchen Table' => 'طاولة مطبخ',
            'Kitchen Shelf' => 'رف مطبخ',
            'Kitchen Waste Bin' => 'سلة مهملات مطبخ',
            'Kitchen Utensils Set' => 'طقم أدوات مطبخ',
            'Dinnerware Set' => 'طقم صحون',
            'Glassware Set' => 'طقم كاسات',
            'Cutlery Set' => 'طقم ملاعق وشوك',

            'Refrigerator' => 'براد',
            'Washing Machine' => 'غسالة',
            'Clothes Dryer' => 'نشافة ملابس',
            'Dishwasher' => 'جلاية صحون',
            'Electric Oven' => 'فرن كهربائي',
            'Gas Oven' => 'فرن غاز',
            'Microwave' => 'مايكرويف',
            'Kitchen Hood' => 'شفاط مطبخ',
            'Air Conditioner' => 'مكيف',
            'Electric Heater' => 'مدفأة كهربائية',
            'Gas Heater' => 'مدفأة غاز',
            'Electric Fan' => 'مروحة كهربائية',
            'Television' => 'تلفزيون',
            'Vacuum Cleaner' => 'مكنسة كهربائية',
            'Blender' => 'خلاط كهربائي',
            'Coffee Machine' => 'ماكينة قهوة',
            'Electric Kettle' => 'غلاية كهربائية',
            'Clothes Iron' => 'مكواة',
            'Electric Water Heater' => 'سخان مي كهربائي',

            'Toilet' => 'كرسي حمام',
            'Bathroom Sink' => 'مغسلة حمام',
            'Bathroom Vanity Cabinet' => 'خزانة مغسلة حمام',
            'Basin Faucet' => 'حنفية مغسلة',
            'Shower Mixer' => 'خلاط دوش',
            'Shower Cabin' => 'كابينة دوش',
            'Bathtub' => 'بانيو',
            'Bathroom Mirror' => 'مراية حمام',
            'Solar Water Heater' => 'سخان مي شمسي',
            'Towel Holder' => 'علاقة مناشف',
            'Bathroom Accessories Set' => 'طقم إكسسوارات حمام',

            'Cement' => 'إسمنت',
            'Reinforcement Steel' => 'حديد تسليح',
            'Concrete Block' => 'بلوك إسمنتي',
            'Construction Sand' => 'رمل بناء',
            'Gravel' => 'بحص',
            'Gypsum' => 'جبصين',
            'AAC Block' => 'بلوك خفيف',
            'Waterproofing Material' => 'مواد عزل مائي',
            'Thermal Insulation' => 'مواد عزل حراري',
            'Construction Timber' => 'خشب طوبار',
            'Steel Mesh' => 'شبك حديد',

            'Ceramic Floor Tiles' => 'بلاط سيراميك أرضيات',
            'Ceramic Wall Tiles' => 'بلاط سيراميك جدران',
            'Porcelain Tiles' => 'بورسلان',
            'Marble Flooring' => 'أرضيات رخام',
            'Granite Flooring' => 'أرضيات غرانيت',
            'Parquet Flooring' => 'باركيه',
            'Interior Paint' => 'دهان داخلي',
            'Wallpaper' => 'ورق جدران',
            'Wall Putty' => 'معجون جدران',
            'Tile Adhesive' => 'لاصق بلاط',
            'Tile Grout' => 'روبة بلاط',
            'Gypsum Board Ceiling' => 'سقف جبس بورد',
            'Decorative Wall Panels' => 'ألواح ديكور جدران',
            'Natural Facade Stone' => 'حجر واجهات طبيعي',
            'Artificial Stone' => 'حجر صناعي',

            'MDF Interior Door' => 'باب داخلي MDF',
            'HDF Interior Door' => 'باب داخلي HDF',
            'WPC Door' => 'باب WPC مقاوم للماء',
            'Solid Wood Door' => 'باب خشب طبيعي',
            'Steel Door' => 'باب حديد',
            'Standard Aluminum Window' => 'شباك ألمنيوم عادي',
            'Double Glazed Aluminum Window' => 'شباك ألمنيوم دبل',
            'UPVC Window' => 'شباك UPVC',
            'Door Handle' => 'مقبض باب',
            'Door Lock' => 'قفل باب',
            'Window Glass' => 'زجاج شبابيك',

            'Electrical Wire 2.5mm' => 'سلك كهرباء 2.5 ملم',
            'Electrical Wire 4mm' => 'سلك كهرباء 4 ملم',
            'Circuit Breaker' => 'قاطع كهربائي',
            'Electrical Distribution Board' => 'لوحة توزيع كهرباء',
            'Light Switch' => 'مفتاح إنارة',
            'Electrical Socket' => 'بريزة كهرباء',
            'Ceiling Chandelier' => 'نجفة سقف',
            'LED Spotlight' => 'سبوت LED',
            'Table Lamp' => 'أباجورة طاولة',
            'LED Strip' => 'شريط إنارة LED',
            'Outdoor Light' => 'إنارة خارجية',

            'PPR Water Pipe' => 'أنبوب مي PPR',
            'PVC Drainage Pipe' => 'أنبوب صرف PVC',
            'Water Valve' => 'محبس مي',
            'Water Pump' => 'مضخة مي',
            'Water Tank' => 'خزان مي',
            'Floor Drain' => 'سيفون أرضي',
            'Tank Float Valve' => 'عوامة خزان',

            'Wooden Desk' => 'مكتب خشب',
            'Office Chair' => 'كرسي مكتب',
            'Filing Cabinet' => 'خزانة ملفات',
            'Study Desk' => 'مكتب دراسة',
            'Shoe Cabinet' => 'خزانة أحذية',
            'Storage Shelves' => 'رفوف تخزين',
            'Bookshelf' => 'مكتبة كتب',

            'Garden Furniture Set' => 'طقم أثاث حديقة',
            'Garden Umbrella' => 'مظلة حديقة',
            'Outdoor Chair' => 'كرسي خارجي',
            'Plant Pot' => 'أصيص زرع',
            'Outdoor Tiles' => 'بلاط خارجي',
            'Metal Fence' => 'سياج معدني',

            'Wall Painting' => 'لوحة حائط',
            'Wall Clock' => 'ساعة حائط',
            'Decorative Vase' => 'فازة ديكور',
            'Indoor Plant' => 'نبتة داخلية',
            'Decorative Mirror' => 'مراية ديكور',
            'Decorative Accessories Set' => 'طقم إكسسوارات ديكور',
            'Decorative Wall Shelf' => 'رف ديكور حائط',

            'Painting Labor' => 'أجرة دهان',
            'Ceramic Installation' => 'أجرة تركيب سيراميك',
            'Porcelain Installation' => 'أجرة تركيب بورسلان',
            'Electrical Installation' => 'أجرة تمديدات كهرباء',
            'Plumbing Installation' => 'أجرة تمديدات صحية',
            'Carpentry Labor' => 'أجرة نجار',
            'Kitchen Installation' => 'أجرة تركيب مطبخ',
            'Furniture Assembly' => 'أجرة تركيب أثاث',
            'Waterproofing Labor' => 'أجرة عزل مائي',
            'Gypsum Board Installation' => 'أجرة تركيب جبس بورد',
            'Demolition and Debris Removal' => 'أجرة هدم وترحيل أنقاض',
            'House Cleaning' => 'أجرة تنظيف منزل',

            'General Bedroom Furniture' => 'أثاث غرفة نوم عام',
            'General Living Room Furniture' => 'أثاث غرفة جلوس عام',
            'General Kitchen Equipment' => 'تجهيزات مطبخ عامة',
            'General Electrical Appliance' => 'جهاز كهربائي عام',
            'General Bathroom Equipment' => 'تجهيزات حمام عامة',
            'General Construction Materials' => 'مواد بناء عامة',
            'General Finishing Materials' => 'مواد إكساء عامة',
            'General Door or Window' => 'باب أو شباك عام',
            'General Electrical Materials' => 'مواد كهربائية عامة',
            'General Plumbing Materials' => 'مواد صحية عامة',
            'General Furniture' => 'أثاث عام',
            'General Outdoor Equipment' => 'تجهيزات خارجية عامة',
            'General Decoration Item' => 'قطعة ديكور عامة',
            'General Labor Service' => 'خدمة عمالة عامة',
        ];

        $arabicCategories = [
            'bedroom' => 'غرفة نوم',
            'living_room' => 'غرفة جلوس',
            'dining' => 'غرفة سفرة',
            'kitchen' => 'مطبخ',
            'appliances' => 'أجهزة كهربائية',
            'bathroom' => 'حمام',
            'construction' => 'مواد بناء',
            'finishing' => 'إكساء وتشطيبات',
            'doors_windows' => 'أبواب وشبابيك',
            'electrical' => 'كهرباء وإنارة',
            'plumbing' => 'تمديدات صحية',
            'other_furniture' => 'أثاث إضافي',
            'outdoor' => 'مساحات خارجية',
            'decoration' => 'ديكور',
            'labor' => 'أجور تركيب وخدمات',
        ];
        $qualityMultipliers = [
            'economical' => [0.70, 0.80],
            'medium'     => [1.00, 1.00],
            'luxury'     => [1.60, 2.00],
        ];

        foreach ($items as $item) {
            [$name, $category, $unit, $min, $max, $keywords] = $item;

            foreach ($qualityMultipliers as $quality => $multipliers) {
                [$minMultiplier, $maxMultiplier] = $multipliers;

                PriceItem::updateOrCreate(
                    [
                        'name' => $name,
                        'quality' => $quality,
                        'unit' => $unit,
                        'is_fallback' => false,
                    ],
                    [
                        'category' => $category,
                        'name_ar' => $arabicNames[$name] ?? $name,
                        'category_ar' => $arabicCategories[$category] ?? $category,
                        'min_price' => round($min * $minMultiplier, 2),
                        'max_price' => round($max * $maxMultiplier, 2),
                        'keywords' => $keywords,
                        'is_active' => true,
                    ]
                );
            }
        }

        // Generic fallback prices for unknown products.
        $fallbacks = [
            ['General Bedroom Furniture', 'bedroom', 'piece', 50, 250],
            ['General Living Room Furniture', 'living_room', 'piece', 30, 300],
            ['General Kitchen Equipment', 'kitchen', 'piece', 20, 200],
            ['General Electrical Appliance', 'appliances', 'piece', 30, 250],
            ['General Bathroom Equipment', 'bathroom', 'piece', 20, 150],
            ['General Construction Materials', 'construction', 'unit', 5, 50],
            ['General Finishing Materials', 'finishing', 'square_meter', 5, 30],
            ['General Door or Window', 'doors_windows', 'piece', 30, 150],
            ['General Electrical Materials', 'electrical', 'piece', 2, 30],
            ['General Plumbing Materials', 'plumbing', 'piece', 2, 40],
            ['General Furniture', 'other_furniture', 'piece', 20, 150],
            ['General Outdoor Equipment', 'outdoor', 'piece', 15, 100],
            ['General Decoration Item', 'decoration', 'piece', 10, 80],
            ['General Labor Service', 'labor', 'job', 20, 100],
        ];

        foreach ($fallbacks as $fallback) {
            [$name, $category, $unit, $min, $max] = $fallback;

            PriceItem::updateOrCreate(
                [
                    'name' => $name,
                    'quality' => null,
                    'is_fallback' => true,
                ],
                [
                    'category' => $category,
                    'name_ar' => $arabicNames[$name] ?? $name,
                    'category_ar' => $arabicCategories[$category] ?? $category,
                    'unit' => $unit,
                    'min_price' => $min,
                    'max_price' => $max,
                    'keywords' => [],
                    'is_active' => true,
                ]
            );
        }
    }
}

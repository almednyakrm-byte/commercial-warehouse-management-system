# نظام إدارة مخازن تجارية (تسجيل، تتبع، تصريف)
==========================

### Overview & Project Purpose

نظام إدارة مخازن تجارية (تسجيل، تتبع، تصريف) هو تطبيق مفتوح المصدر يهدف إلى تسهيل إدارة مخازن الشركات من خلال تسجيل وتتبع وتحليل البيانات المتعلقة بالمخازن. يهدف هذا النظام إلى تحسين كفاءة إدارة المخازن وتحسين جودة الخدمات المقدمة للمشتري.

### Project Structure Mapping

bash
.
├── docker-compose.yml
├── README.md
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── product.py
│   │   ├── stock.py
│   │   └── supplier.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── product_routes.py
│   │   ├── stock_routes.py
│   │   └── supplier_routes.py
│   ├── schemas
│   │   ├── __init__.py
│   │   ├── product_schema.py
│   │   ├── stock_schema.py
│   │   └── supplier_schema.py
│   ├── services
│   │   ├── __init__.py
│   │   ├── product_service.py
│   │   ├── stock_service.py
│   │   └── supplier_service.py
│   └── utils
│       ├── __init__.py
│       └── database.py
├── config
│   ├── __init__.py
│   ├── database.py
│   └── settings.py
├── requirements.txt
└── tests
    ├── __init__.py
    ├── test_app.py
    └── test_utils.py


### Step-by-Step Instructions on Running the Environment using Docker-compose up

1. **Install Docker and Docker Compose**: Ensure you have Docker and Docker Compose installed on your system.
2. **Clone the Repository**: Clone this repository to your local machine using `git clone`.
3. **Navigate to the Project Directory**: Navigate to the project directory using `cd`.
4. **Build the Docker Image**: Run `docker-compose build` to build the Docker image.
5. **Run the Docker Container**: Run `docker-compose up` to start the Docker container.
6. **Access the Application**: Access the application using `http://localhost:5000` in your web browser.

### Listing of Modules, Tables, and Roles

#### Modules

*   **Product Module**: يتيح هذا المódulo إدارة المنتجات، بما في ذلك تسجيل المنتجات وتحديثها.
*   **Stock Module**: يتيح هذا المódulo إدارة المخازن، بما في ذلك تسجيل المخازن وتحديثها.
*   **Supplier Module**: يتيح هذا المódول إدارة الموردين، بما في ذلك تسجيل الموردين وتحديثهم.

#### Tables

*   **Products Table**: يحتوي هذا الجدول على بيانات المنتجات، بما في ذلك اسم المنتج ووصف المنتج والقيمة السوقية.
*   **Stocks Table**: يحتوي هذا الجدول على بيانات المخازن، بما في ذلك اسم المخزن ووصف المخزن والقيمة السوقية.
*   **Suppliers Table**: يحتوي هذا الجدول على بيانات الموردين، بما في ذلك اسم المورد ووصف المورد والقيمة السوقية.

#### Roles

*   **Admin Role**: يتيح هذا الدور إدارة النظام، بما في ذلك إدارة الموديلات وإدارة الجداول.
*   **User Role**: يتيح هذا الدور استخدام النظام، بما في ذلك تسجيل الدخول وتسجيل الخروج.

### Contact Developer Details

*   **Name**: [Developer Name]
*   **Email**: [Developer Email]
*   **Phone**: [Developer Phone]
*   **LinkedIn**: [Developer LinkedIn]
*   **GitHub**: [Developer GitHub]

Note: Replace the developer details with your actual details.

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com

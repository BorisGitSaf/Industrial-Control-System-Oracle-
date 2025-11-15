CREATE TABLE components (
    component_id SERIAL PRIMARY KEY,
    component_name VARCHAR(100) NOT NULL,
    description TEXT,
    part_number VARCHAR(50) UNIQUE,
    unit_of_measure VARCHAR(20),
    current_stock INTEGER DEFAULT 0,
    min_stock INTEGER DEFAULT 0,
    supplier_info TEXT
);


CREATE TABLE products (
    product_id SERIAL PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    description TEXT,
    product_code VARCHAR(50) UNIQUE,
    version VARCHAR(20),
    revision_date DATE
);


CREATE TABLE product_structure (
    structure_id SERIAL PRIMARY KEY,
    product_id INTEGER REFERENCES products(product_id),
    component_id INTEGER REFERENCES components(component_id),
    quantity INTEGER NOT NULL CHECK (quantity > 0),
    notes TEXT,
    UNIQUE (product_id, component_id)
);


CREATE TABLE assembly_operations (
    asop_id SERIAL PRIMARY KEY,
    operation_name VARCHAR(100) NOT NULL,
    description TEXT,
    standard_time_minutes INTEGER,
    required_equipment TEXT
);


CREATE TABLE assembly_routes (
    route_id SERIAL PRIMARY KEY,
    product_id INTEGER REFERENCES products(product_id),
    operation_id INTEGER REFERENCES assembly_operations(operation_id),
    sequence_number INTEGER NOT NULL,
    workstation VARCHAR(50),
    UNIQUE (product_id, sequence_number)
);
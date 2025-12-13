<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class RealCustomersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Mr. Saman Perera',
                'email' => 'saman.perera@gmail.com',
                'phone' => '0771234567',
                'address' => 'No. 45, Galle Road, Colombo 06',
                'nic' => '890123456V',
                'customer_type' => 'individual',
                'status' => 'active',
                'registration_date' => '2024-01-15',
                'gender' => 'male',
                'preferred_contact_method' => 'phone',
            ],
            [
                'name' => 'Mrs. Kumari Silva',
                'email' => 'kumari.silva@yahoo.com',
                'phone' => '0777654321',
                'address' => 'No. 78, Kandy Road, Kelaniya',
                'nic' => '751234567V',
                'customer_type' => 'individual',
                'status' => 'active',
                'registration_date' => '2024-02-03',
                'gender' => 'female',
                'preferred_contact_method' => 'email',
            ],
            [
                'name' => 'ABC Transport (Pvt) Ltd',
                'email' => 'info@abctransport.lk',
                'phone' => '0112345678',
                'address' => 'No. 125, Baseline Road, Colombo 09',
                'id_number' => '199412345678',
                'customer_type' => 'corporate',
                'status' => 'active',
                'registration_date' => '2024-01-20',
                'preferred_contact_method' => 'email',
            ],
            [
                'name' => 'Dr. Nimal Fernando',
                'email' => 'nimal.fernando@outlook.com',
                'phone' => '0759876543',
                'address' => 'No. 23, Temple Road, Nugegoda',
                'nic' => '801234567V',
                'customer_type' => 'individual',
                'status' => 'active',
                'registration_date' => '2024-02-14',
                'gender' => 'male',
                'preferred_contact_method' => 'phone',
            ],
            [
                'name' => 'Miss Chathurika Jayasinghe',
                'email' => 'chathurika.jay@gmail.com',
                'phone' => '0701234567',
                'address' => 'No. 67, Maharagama Road, Kottawa',
                'nic' => '931234567V',
                'customer_type' => 'individual',
                'status' => 'active',
                'registration_date' => '2024-03-05',
                'gender' => 'female',
                'preferred_contact_method' => 'email',
                'date_of_birth' => '1993-05-15',
            ],
            [
                'name' => 'Lanka Logistics Solutions',
                'email' => 'operations@lankalogistics.com',
                'phone' => '0115678901',
                'address' => 'No. 89, Industrial Zone, Katunayake',
                'id_number' => '200123456789',
                'customer_type' => 'corporate',
                'status' => 'active',
                'registration_date' => '2024-01-30',
                'preferred_contact_method' => 'email',
            ],
            [
                'name' => 'Mr. Rohan Wickramasinghe',
                'email' => 'rohan.wickrama@hotmail.com',
                'phone' => '0712345678',
                'address' => 'No. 156, Ratmalana Road, Moratuwa',
                'nic' => '851234567V',
                'customer_type' => 'individual',
                'status' => 'active',
                'registration_date' => '2024-02-20',
                'gender' => 'male',
                'preferred_contact_method' => 'phone',
                'date_of_birth' => '1985-08-12',
            ],
            [
                'name' => 'Mrs. Sandamali Rajapaksa',
                'email' => 'sandamali.r@gmail.com',
                'phone' => '0789876543',
                'address' => 'No. 34, Flower Road, Colombo 07',
                'nic' => '791234567V',
                'customer_type' => 'individual',
                'status' => 'active',
                'registration_date' => '2024-03-10',
                'gender' => 'female',
                'preferred_contact_method' => 'phone',
                'date_of_birth' => '1979-11-22',
            ],
            [
                'name' => 'Green Taxi Service',
                'email' => 'admin@greentaxi.lk',
                'phone' => '0117890123',
                'address' => 'No. 201, High Level Road, Maharagama',
                'id_number' => '201987654321',
                'customer_type' => 'corporate',
                'status' => 'active',
                'registration_date' => '2024-02-01',
                'preferred_contact_method' => 'email',
            ],
            [
                'name' => 'Mr. Asanka Bandara',
                'email' => 'asanka.bandara@yahoo.com',
                'phone' => '0765432198',
                'address' => 'No. 98, Pelawatta Road, Battaramulla',
                'nic' => '871234567V',
                'customer_type' => 'individual',
                'status' => 'active',
                'registration_date' => '2024-03-01',
                'gender' => 'male',
                'preferred_contact_method' => 'email',
                'date_of_birth' => '1987-06-30',
            ],
        ];

        foreach ($customers as $customerData) {
            Customer::create($customerData);
        }

        $this->command->info('✅ Successfully created 10 real customers for Vehicle Washing Centre Salawa');
    }
}
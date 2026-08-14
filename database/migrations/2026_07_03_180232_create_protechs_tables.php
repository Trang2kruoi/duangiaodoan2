<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('Categories', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Name', 100);
            $table->string('Slug', 100);
            $table->string('Description', 500)->nullable();
        });

        Schema::create('Brands', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Name', 100);
            $table->string('Description', 500)->nullable();
            $table->string('Logo', 250)->nullable();
        });

        Schema::create('Products', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Name', 250);
            $table->string('Slug', 250);
            $table->string('SKU', 50);
            $table->decimal('Price', 18, 2);
            $table->decimal('OriginalPrice', 18, 2)->nullable();
            $table->text('Description')->nullable();
            $table->text('Specifications')->nullable();
            $table->string('ImageUrl', 500)->nullable();
            $table->text('ImageGallery')->nullable();
            $table->boolean('IsFeatured')->default(false);
            $table->boolean('IsSale')->default(false);
            $table->boolean('IsBestSeller')->default(false);
            $table->integer('Stock');
            $table->unsignedBigInteger('CategoryId');
            $table->unsignedBigInteger('BrandId');

            $table->foreign('CategoryId')->references('Id')->on('Categories')->onDelete('cascade');
            $table->foreign('BrandId')->references('Id')->on('Brands')->onDelete('cascade');
        });

        Schema::create('Orders', function (Blueprint $table) {
            $table->id('Id');
            $table->string('FullName', 100);
            $table->string('Email', 100);
            $table->string('PhoneNumber', 20);
            $table->string('ShippingAddress', 500);
            $table->string('OrderNotes', 1000)->nullable();
            $table->datetime('OrderDate');
            $table->decimal('TotalAmount', 18, 2);
            $table->string('PaymentMethod', 50)->default('COD');
        });

        Schema::create('OrderDetails', function (Blueprint $table) {
            $table->id('Id');
            $table->unsignedBigInteger('OrderId');
            $table->unsignedBigInteger('ProductId');
            $table->integer('Quantity');
            $table->decimal('UnitPrice', 18, 2);

            $table->foreign('OrderId')->references('Id')->on('Orders')->onDelete('cascade');
            $table->foreign('ProductId')->references('Id')->on('Products')->onDelete('cascade');
        });

        Schema::create('RecruitmentPosts', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Title', 250);
            $table->string('Department', 100);
            $table->string('Location', 100);
            $table->string('SalaryRange', 100);
            $table->text('Description');
            $table->text('Requirements');
            $table->text('Benefits');
            $table->datetime('Deadline');
        });

        Schema::create('JobApplications', function (Blueprint $table) {
            $table->id('Id');
            $table->unsignedBigInteger('RecruitmentPostId');
            $table->string('FullName', 100);
            $table->string('Email', 100);
            $table->string('PhoneNumber', 20);
            $table->string('CVUrlOrText', 1000)->nullable();
            $table->string('CoverLetter', 2000)->nullable();
            $table->datetime('AppliedDate');

            $table->foreign('RecruitmentPostId')->references('Id')->on('RecruitmentPosts')->onDelete('cascade');
        });

        Schema::create('Articles', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Title', 250);
            $table->string('Slug', 250);
            $table->string('Summary', 500);
            $table->text('Content');
            $table->string('ImageUrl', 500)->nullable();
            $table->datetime('CreatedDate');
        });

        Schema::create('ContactMessages', function (Blueprint $table) {
            $table->id('Id');
            $table->string('FullName', 100);
            $table->string('Email', 100);
            $table->string('PhoneNumber', 20);
            $table->string('CompanyName', 200)->nullable();
            $table->string('CompanyScale', 50)->nullable();
            $table->json('ServiceNeeds')->nullable();
            $table->text('Message')->nullable();
            $table->datetime('CreatedDate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ContactMessages');
        Schema::dropIfExists('Articles');
        Schema::dropIfExists('JobApplications');
        Schema::dropIfExists('RecruitmentPosts');
        Schema::dropIfExists('OrderDetails');
        Schema::dropIfExists('Orders');
        Schema::dropIfExists('Products');
        Schema::dropIfExists('Brands');
        Schema::dropIfExists('Categories');
    }
};

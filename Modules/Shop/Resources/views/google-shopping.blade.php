<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">
    <channel>
        <title>{{ $storeName }}</title>
        <link>{{ $storeUrl }}</link>
        <description>{{ $storeDescription }}</description>
@foreach ($items as $item)
        <item>
            <g:id>{{ $item['id'] }}</g:id>
            <g:title>{{ $item['title'] }}</g:title>
            <g:description>{{ $item['description'] }}</g:description>
            <g:link>{{ $item['link'] }}</g:link>
            <g:image_link>{{ $item['image_link'] }}</g:image_link>
@foreach ($item['additional_image_links'] as $extraImage)
            <g:additional_image_link>{{ $extraImage }}</g:additional_image_link>
@endforeach
            <g:availability>{{ $item['availability'] }}</g:availability>
            <g:price>{{ $item['price'] }}</g:price>
@if ($item['sale_price'] !== null)
            <g:sale_price>{{ $item['sale_price'] }}</g:sale_price>
@endif
            <g:condition>{{ $item['condition'] }}</g:condition>
            <g:brand>{{ $item['brand'] }}</g:brand>
            <g:identifier_exists>no</g:identifier_exists>
@if ($item['product_type'])
            <g:product_type>{{ $item['product_type'] }}</g:product_type>
@endif
            <g:shipping>
                <g:country>EG</g:country>
                <g:service>Standard</g:service>
                <g:price>{{ $item['shipping_price'] }}</g:price>
            </g:shipping>
        </item>
@endforeach
    </channel>
</rss>

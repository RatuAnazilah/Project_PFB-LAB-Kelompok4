function formatRupiah(angka){
    return "Rp " + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function hitungTotal(){
    const semuaCek = document.querySelectorAll(".cek");
    let total = 0;

    semuaCek.forEach(function(cek){
        if(cek.checked){
            total += Number(cek.getAttribute("data-subtotal"));
        }
    });

    document.getElementById("total-pilih").textContent = formatRupiah(total);
}

function pilihSemua(){
    const cekSemua = document.getElementById("cek-semua");

    document.querySelectorAll(".cek").forEach(function(cek){
        cek.checked = cekSemua.checked;
    });

    hitungTotal();
}

function aturCekSemua(){
    const jumlah = document.querySelectorAll(".cek").length;
    const dicentang = document.querySelectorAll(".cek:checked").length;

    document.getElementById("cek-semua").checked = jumlah === dicentang;
}

function ubahQty(productID, input){
    document.getElementById("qty-product").value = productID;
    document.getElementById("qty-jumlah").value = input.value;
    document.getElementById("form-qty").submit();
}

function cekPilihan(){
    if(document.querySelectorAll(".cek:checked").length === 0){
        document.getElementById("cart-error").textContent = "Please select at least one product.";
        return false;
    }
    return true;
}

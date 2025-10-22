/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */
package pro;

import com.google.gson.Gson;
import com.google.gson.reflect.TypeToken;
import java.lang.reflect.Type;
import java.net.URI;
import java.net.http.HttpClient;
import java.net.http.HttpRequest;
import java.net.http.HttpRequest.BodyPublishers;
import java.net.http.HttpResponse;
import java.net.http.HttpResponse.BodyHandlers;
import java.util.ArrayList;

public class clienteProductos {

    private final Gson gson = new Gson();
    private final HttpClient cliente = HttpClient.newHttpClient();
    private final String ApiUrl = "http://localhost/repaso/api.php";

    public String construirParametros(productos producto) {
        return "NOMBRE=" + producto.getNombre()
                + "&CANTIDAD=" + producto.getCantidad()
                + "&PRECIO=" + producto.getPrecio();
    }

    public ArrayList<productos> obtenerProductos() {
        try {
            HttpRequest peticion = HttpRequest.newBuilder()
                    .uri(new URI(ApiUrl))
                    .GET()
                    .build();

            HttpResponse<String> respuesta = cliente.send(peticion, HttpResponse.BodyHandlers.ofString());

            if (respuesta.statusCode() == 200) {
                Type tipoLista = new TypeToken<ArrayList<productos>>() {}.getType();
                return gson.fromJson(respuesta.body(), tipoLista);
            }
        } catch (Exception e) {
            System.out.println("Error al obtener productos: " + e.getMessage());
        }
        return new ArrayList<>(); 
    }

   
    public boolean registrarProducto(productos producto) {
        try {
            String parametros = construirParametros(producto);

            HttpRequest peticion = HttpRequest.newBuilder()
                    .uri(new URI(ApiUrl))
                    .header("Content-Type", "application/x-www-form-urlencoded")
                    .POST(HttpRequest.BodyPublishers.ofString(parametros))
                    .build();

            HttpResponse<String> respuesta = cliente.send(peticion, HttpResponse.BodyHandlers.ofString());
            System.out.println("Respuesta del servidor: " + respuesta.body());
            return respuesta.statusCode() == 200;

        } catch (Exception e) {
            System.out.println("Error al registrar producto: " + e.getMessage());
        }
        return false;
    }

    public boolean eliminarProducto(int id) {
        try {
            HttpRequest request = HttpRequest.newBuilder()
                    .uri(new URI(ApiUrl + "?ID=" + id))
                    .DELETE()
                    .build();

            HttpResponse<String> response = cliente.send(request, HttpResponse.BodyHandlers.ofString());
            System.out.println("Respuesta del servidor: " + response.body());
            return response.statusCode() == 200;
        } catch (Exception e) {
            System.out.println("Error al eliminar producto: " + e.getMessage());
            return false;
        }
    }

    public boolean actualizarProducto(productos producto) {
        try {
            String url = ApiUrl + "?ID=" + producto.getId()
                    + "&NOMBRE=" + producto.getNombre()
                    + "&CANTIDAD=" + producto.getCantidad()
                    + "&PRECIO=" + producto.getPrecio();
            
            HttpRequest request = HttpRequest.newBuilder()
                    .uri(new URI(url))
                    .PUT(HttpRequest.BodyPublishers.noBody())
                    .build();

            HttpResponse<String> response = cliente.send(request, HttpResponse.BodyHandlers.ofString());
            System.out.println("Respuesta del servidor: " + response.body());
            return response.statusCode() == 200;
        } catch (Exception e) {
            System.out.println("Error al actualizar producto: " + e.getMessage());
            return false;
        }
    }

    public productos buscarPorId(int id) {
        try {
            HttpRequest request = HttpRequest.newBuilder()
                    .uri(new URI(ApiUrl + "?ID=" + id))
                    .GET()
                    .build();

            HttpResponse<String> response = cliente.send(request, HttpResponse.BodyHandlers.ofString());
            if (response.statusCode() == 200) {
                String responseBody = response.body();
                if (!responseBody.contains("Producto no encontrado")) {
                    ArrayList<productos> lista = gson.fromJson(responseBody,
                            new TypeToken<ArrayList<productos>>() {}.getType());
                    return lista.isEmpty() ? null : lista.get(0);
                }
            }
        } catch (Exception e) {
            System.out.println("Error al buscar producto por ID: " + e.getMessage());
        }
        return null;
    }

    public ArrayList<productos> buscarPorNombre(String nombre) {
        try {
            HttpRequest request = HttpRequest.newBuilder()
                    .uri(new URI(ApiUrl + "?NOMBRE=" + nombre))
                    .GET()
                    .build();

            HttpResponse<String> response = cliente.send(request, HttpResponse.BodyHandlers.ofString());
            if (response.statusCode() == 200) {
                String responseBody = response.body();
                if (!responseBody.contains("Producto no encontrado")) {
                    Type tipoLista = new TypeToken<ArrayList<productos>>() {}.getType();
                    return gson.fromJson(responseBody, tipoLista);
                }
            }
        } catch (Exception e) {
            System.out.println("Error al buscar producto por nombre: " + e.getMessage());
        }
        return new ArrayList<>();
    }

    // Método especial para aumentar stock de un producto existente
    public boolean aumentarStock(String nombre, int cantidad, double precio) {
        productos producto = new productos(nombre, cantidad, precio);
        return registrarProducto(producto);
    }
}
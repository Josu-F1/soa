/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */
package com.mycompany.soa;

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

public class ClienteEstudiante2 {

    private final Gson gson = new Gson();
    private final HttpClient cliente = HttpClient.newHttpClient();
    private final String ApiUrl = "http://localhost/Grupo2/src/main/java/API/api.php";

    public String construirParametros(Estudiante2 estudiante) {
        return "CEDULA=" + estudiante.getCEDULA()
                + "&NOMBRE=" + estudiante.getNOMBRE()
                + "&APELLIDO=" + estudiante.getAPELLIDO()
                + "&DIRECCION=" + estudiante.getDIRECCION()
                + "&TELEFONO=" + estudiante.getTELEFONO();
    }

    public ArrayList<Estudiante2> obtenerEstudiantes() {
    try {
        HttpRequest peticion = HttpRequest.newBuilder()
                .uri(new URI(ApiUrl))
                .GET()
                .build();

        HttpResponse<String> respuesta = cliente.send(peticion, HttpResponse.BodyHandlers.ofString());

        if (respuesta.statusCode() == 200) {
            Type tipoLista = new TypeToken<ArrayList<Estudiante2>>() {}.getType();
            return gson.fromJson(respuesta.body(), tipoLista);
        }
    } catch (Exception e) {
        System.out.println("Error al obtener estudiantes: " + e.getMessage());
    }
    return new ArrayList<>(); 
}


public boolean registrarEstudiante(Estudiante2 estudiante) {
    try {
        String json = gson.toJson(estudiante);

        HttpRequest peticion = HttpRequest.newBuilder()
                .uri(new URI(ApiUrl))
                .header("Content-Type", "application/json")
                .POST(HttpRequest.BodyPublishers.ofString(json))
                .build();

        HttpResponse<String> respuesta = cliente.send(peticion, HttpResponse.BodyHandlers.ofString());
        return respuesta.statusCode() == 200 || respuesta.statusCode() == 201;

    } catch (Exception e) {
        System.out.println("Error al registrar estudiante: " + e.getMessage());
    }
    return false;
}

public boolean eliminarEstudiante(String cedula) {
    try {
        HttpRequest request = HttpRequest.newBuilder()
                .uri(new URI(ApiUrl + "?CEDULA=" + cedula))
                .DELETE()
                .build();

        HttpResponse<String> response = cliente.send(request, HttpResponse.BodyHandlers.ofString());
        return response.statusCode() == 200;
    } catch (Exception e) {
        System.out.println("Error al eliminar estudiante: " + e.getMessage());
        return false;
    }
}

public boolean actualizarEstudiante(Estudiante2 estudiante) {
    try {
        String json = gson.toJson(estudiante);
        HttpRequest request = HttpRequest.newBuilder()
                .uri(new URI(ApiUrl))
                .header("Content-Type", "application/json")
                .PUT(HttpRequest.BodyPublishers.ofString(json))
                .build();

        HttpResponse<String> response = cliente.send(request, HttpResponse.BodyHandlers.ofString());
        return response.statusCode() == 200 || response.statusCode() == 201;
    } catch (Exception e) {
        System.out.println("Error al actualizar estudiante: " + e.getMessage());
        return false;
    }
}

public Estudiante2 buscarPorCedula(String cedula) {
    try {
        HttpRequest request = HttpRequest.newBuilder()
                .uri(new URI(ApiUrl + "?CEDULA=" + cedula))
                .GET()
                .build();

        HttpResponse<String> response = cliente.send(request, HttpResponse.BodyHandlers.ofString());
        if (response.statusCode() == 200) {
            ArrayList<Estudiante2> lista = gson.fromJson(response.body(),
                    new TypeToken<ArrayList<Estudiante2>>() {}.getType());
            return lista.isEmpty() ? null : lista.get(0);
        }
    } catch (Exception e) {
        System.out.println("Error al buscar estudiante: " + e.getMessage());
    }
    return null;
}

    
}
